using System.Data;
using System.Drawing.Printing;

namespace BusReservationWinForms;

public class ReservationsControl : UserControl
{
    DataGridView grid = Theme.Grid();
    ComboBox trip = new() { Width = 430, DropDownStyle = ComboBoxStyle.DropDownList, Font = Theme.NormalFont };
    ComboBox pay = new() { Width = 150, DropDownStyle = ComboBoxStyle.DropDownList, Font = Theme.NormalFont };
    TextBox passenger = Theme.Input("Passenger Name"), contact = Theme.Input("Contact Number"), seat = Theme.Input("Seat Number");

    Button save = Theme.Button("Book");
    Button edit = Theme.Button("Edit Selected");
    Button print = Theme.Button("Print Ticket");
    Button cancel = Theme.DangerButton("Cancel Edit");

    int? editingReservationId = null;
    string ticketText = "";

    public ReservationsControl()
    {
        pay.Items.AddRange(new[] { "unpaid", "paid" });
        pay.SelectedIndex = 0;

        save.Click += Save;
        edit.Click += EditSelected;
        print.Click += PrintSelected;
        cancel.Click += CancelEdit;
        cancel.Visible = false;

        var root = new TableLayoutPanel { Dock = DockStyle.Fill, RowCount = 2, Padding = new Padding(18), BackColor = Theme.Background };
        root.RowStyles.Add(new RowStyle(SizeType.Absolute, 165));
        root.RowStyles.Add(new RowStyle(SizeType.Percent, 100));

        var form = Theme.Card(); form.Dock = DockStyle.Fill;
        var fields = new FlowLayoutPanel { Dock = DockStyle.Fill, WrapContents = true, AutoScroll = true, BackColor = Theme.Surface };

        fields.Controls.AddRange(new Control[] { Theme.Field("Trip", trip, 450), Theme.Field("Passenger Name", passenger), Theme.Field("Contact Number", contact), Theme.Field("Seat Number", seat), Theme.Field("Payment", pay, 170), save, edit, print, cancel });
        form.Controls.Add(fields); root.Controls.Add(form, 0, 0); root.Controls.Add(grid, 0, 1); Controls.Add(root);

        grid.CellDoubleClick += (_, _) => EditSelected(null, EventArgs.Empty);
        LoadLookups(); LoadData();
    }

    void LoadLookups()
    {
        try
        {
            trip.DataSource = ApiClient.GetData("trips.php?lookup=reservation");
            trip.DisplayMember = "label";
            trip.ValueMember = "id";
        }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void LoadData()
    {
        try
        {
            grid.DataSource = ApiClient.GetData("reservations.php");
            if (grid.Columns.Contains("id")) grid.Columns["id"].Visible = false;
            if (grid.Columns.Contains("trip_id")) grid.Columns["trip_id"].Visible = false;
        }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void Save(object? s, EventArgs e)
    {
        if (!ValidateReservationInputs()) return;

        int selectedTripId = Convert.ToInt32(trip.SelectedValue);
        int seatNumber = int.Parse(seat.Text.Trim());

        try
        {
            var data = new
            {
                trip_id = selectedTripId,
                passenger_name = passenger.Text.Trim(),
                passenger_contact = contact.Text.Trim(),
                seat_number = seatNumber,
                payment_status = pay.Text
            };

            if (editingReservationId == null)
            {
                ApiClient.Post("reservations.php", data);
                MessageBox.Show("Reservation saved successfully.", "Success", MessageBoxButtons.OK, MessageBoxIcon.Information);
            }
            else
            {
                ApiClient.Put("reservations.php?id=" + editingReservationId.Value, data);
                MessageBox.Show("Reservation updated successfully.", "Updated", MessageBoxButtons.OK, MessageBoxIcon.Information);
            }

            ClearForm();
            LoadData();
        }
        catch (Exception ex)
        {
            MessageBox.Show("Could not save reservation. " + ex.Message, "API Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
        }
    }

    bool ValidateReservationInputs()
    {
        if (trip.SelectedValue == null) { MessageBox.Show("Please select a trip.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); return false; }
        if (string.IsNullOrWhiteSpace(passenger.Text)) { MessageBox.Show("Passenger name is required.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); passenger.Focus(); return false; }
        if (string.IsNullOrWhiteSpace(contact.Text) || !contact.Text.Trim().All(char.IsDigit)) { MessageBox.Show("Contact number must contain numbers only.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); contact.Focus(); return false; }
        if (!int.TryParse(seat.Text.Trim(), out int seatNumber) || seatNumber <= 0) { MessageBox.Show("Seat number must be a valid number greater than 0.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); seat.Focus(); return false; }
        return true;
    }

    void EditSelected(object? s, EventArgs e)
    {
        if (grid.CurrentRow == null) { MessageBox.Show("Please select a reservation to edit.", "No Selection", MessageBoxButtons.OK, MessageBoxIcon.Warning); return; }
        editingReservationId = Convert.ToInt32(grid.CurrentRow.Cells["id"].Value);
        trip.SelectedValue = Convert.ToInt32(grid.CurrentRow.Cells["trip_id"].Value);
        passenger.Text = grid.CurrentRow.Cells["Passenger"].Value?.ToString() ?? "";
        contact.Text = grid.CurrentRow.Cells["Contact"].Value?.ToString() ?? "";
        seat.Text = grid.CurrentRow.Cells["Seat"].Value?.ToString() ?? "";
        pay.Text = grid.CurrentRow.Cells["Payment"].Value?.ToString() ?? "unpaid";
        save.Text = "Update Reservation";
        cancel.Visible = true;
    }

    void CancelEdit(object? s, EventArgs e) => ClearForm();

    void ClearForm()
    {
        editingReservationId = null;
        passenger.Clear(); contact.Clear(); seat.Clear(); pay.SelectedIndex = 0;
        if (trip.Items.Count > 0) trip.SelectedIndex = 0;
        save.Text = "Book";
        cancel.Visible = false;
    }

    void PrintSelected(object? s, EventArgs e)
    {
        if (grid.CurrentRow == null) { MessageBox.Show("Please select a reservation to print.", "No Selection", MessageBoxButtons.OK, MessageBoxIcon.Warning); return; }

        string payment = grid.CurrentRow.Cells["Payment"].Value?.ToString() ?? "unpaid";
        if (!payment.Equals("paid", StringComparison.OrdinalIgnoreCase))
        {
            MessageBox.Show("Pay first before printing the bus ticket reservation.", "Payment Required", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            return;
        }

        ticketText = BuildTicketText(grid.CurrentRow);

        using PrintDocument document = new();
        document.DocumentName = "Bus Ticket Reservation";
        document.PrintPage += PrintTicketPage;

        using PrintPreviewDialog preview = new() { Document = document, Width = 900, Height = 700 };
        preview.ShowDialog();
    }

    string BuildTicketText(DataGridViewRow row)
    {
        return "BUS TICKET RESERVATION\n" +
            "======================\n\n" +
            $"Passenger Name: {row.Cells["Passenger"].Value}\n" +
            $"Contact Number: {row.Cells["Contact"].Value}\n" +
            $"Bus Number: {row.Cells["Bus"].Value}\n" +
            $"Route: {row.Cells["Route"].Value}\n" +
            $"Date and Time: {row.Cells["Dates"].Value}\n" +
            $"Seat Number: {row.Cells["Seat"].Value}\n" +
            $"Fare Fee: PHP {Convert.ToDecimal(row.Cells["Fare_Fee"].Value):N2}\n" +
            $"Payment Status: {row.Cells["Payment"].Value}\n\n" +
            "Status: Reserved and Paid\n";
    }

    void PrintTicketPage(object? sender, PrintPageEventArgs e)
    {
        using Font titleFont = new("Segoe UI", 18, FontStyle.Bold);
        using Font bodyFont = new("Segoe UI", 12, FontStyle.Regular);
        float y = 60;
        e.Graphics.DrawString("BusReserve", titleFont, Brushes.Black, 60, y);
        y += 50;
        e.Graphics.DrawString(ticketText, bodyFont, Brushes.Black, 60, y);
    }
}
