namespace BusReservationWinForms;

public class BusesControl : UserControl
{
    DataGridView grid = Theme.Grid();
    TextBox number = Theme.Input("Bus Number"), name = Theme.Input("Bus Name"), seats = Theme.Input("Total Seats");
    ComboBox status = new() { Width = 230, DropDownStyle = ComboBoxStyle.DropDownList, Font = Theme.NormalFont };

    public BusesControl()
    {
        status.Items.AddRange(new[] { "active", "maintenance" });
        status.SelectedIndex = 0;
        var root = new TableLayoutPanel { Dock = DockStyle.Fill, RowCount = 2, Padding = new Padding(18), BackColor = Theme.Background };
        root.RowStyles.Add(new RowStyle(SizeType.Absolute, 135));
        root.RowStyles.Add(new RowStyle(SizeType.Percent, 100));
        var form = Theme.Card(); form.Dock = DockStyle.Fill;
        var fields = new FlowLayoutPanel { Dock = DockStyle.Fill, WrapContents = true, AutoScroll = true, BackColor = Theme.Surface };
        var save = Theme.Button("Add Bus"); save.Click += Save;
        var delete = Theme.DangerButton("Delete Selected"); delete.Click += Delete;
        fields.Controls.AddRange(new Control[] { Theme.Field("Bus Number", number), Theme.Field("Bus Name", name), Theme.Field("Total Seats", seats), Theme.Field("Status", status), save, delete });
        form.Controls.Add(fields); root.Controls.Add(form, 0, 0); root.Controls.Add(grid, 0, 1); Controls.Add(root);
        LoadData();
    }

    void LoadData()
    {
        try { grid.DataSource = ApiClient.GetData("buses.php"); }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void Save(object? s, EventArgs e)
    {
        if (string.IsNullOrWhiteSpace(number.Text)) { MessageBox.Show("Bus Number is required.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); number.Focus(); return; }
        if (!number.Text.Any(char.IsLetter) || !number.Text.Any(char.IsDigit)) { MessageBox.Show("Bus Number must contain both letters and numbers.\n\nExample: BUS101 or AB123", "Invalid Bus Number", MessageBoxButtons.OK, MessageBoxIcon.Warning); number.Focus(); return; }
        if (string.IsNullOrWhiteSpace(name.Text)) { MessageBox.Show("Bus Name is required.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); name.Focus(); return; }
        if (!int.TryParse(seats.Text, out int totalSeats) || totalSeats <= 0) { MessageBox.Show("Total Seats must be a valid number greater than 0.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); seats.Focus(); return; }
        try
        {
            ApiClient.Post("buses.php", new { bus_number = number.Text.Trim(), bus_name = name.Text.Trim(), total_seats = totalSeats, status = status.Text });
            MessageBox.Show("Bus added successfully.", "Success", MessageBoxButtons.OK, MessageBoxIcon.Information);
            number.Clear(); name.Clear(); seats.Clear(); status.SelectedIndex = 0; LoadData();
        }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void Delete(object? s, EventArgs e)
    {
        if (grid.CurrentRow == null) { MessageBox.Show("Please select a bus first.", "No Selection", MessageBoxButtons.OK, MessageBoxIcon.Warning); return; }
        if (MessageBox.Show("Delete selected bus?", "Confirm", MessageBoxButtons.YesNo, MessageBoxIcon.Question) != DialogResult.Yes) return;
        try { ApiClient.Delete("buses.php?id=" + grid.CurrentRow.Cells["id"].Value); LoadData(); }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }
}
