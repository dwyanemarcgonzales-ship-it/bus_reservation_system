namespace BusReservationWinForms;

public class TripsControl : UserControl
{
    DataGridView grid = Theme.Grid();
    ComboBox bus = new() { Width = 230, DropDownStyle = ComboBoxStyle.DropDownList, Font = Theme.NormalFont };
    ComboBox route = new() { Width = 280, DropDownStyle = ComboBoxStyle.DropDownList, Font = Theme.NormalFont };
    DateTimePicker dep = new() { Width = 220, Format = DateTimePickerFormat.Custom, CustomFormat = "yyyy-MM-dd HH:mm", Font = Theme.NormalFont };
    DateTimePicker arr = new() { Width = 220, Format = DateTimePickerFormat.Custom, CustomFormat = "yyyy-MM-dd HH:mm", Font = Theme.NormalFont };

    public TripsControl()
    {
        var root = new TableLayoutPanel { Dock = DockStyle.Fill, RowCount = 2, Padding = new Padding(18), BackColor = Theme.Background };
        root.RowStyles.Add(new RowStyle(SizeType.Absolute, 135));
        root.RowStyles.Add(new RowStyle(SizeType.Percent, 100));
        var form = Theme.Card(); form.Dock = DockStyle.Fill;
        var fields = new FlowLayoutPanel { Dock = DockStyle.Fill, WrapContents = true, AutoScroll = true, BackColor = Theme.Surface };
        var save = Theme.Button("Add Trip"); save.Click += Save;
        var delete = Theme.DangerButton("Delete Selected"); delete.Click += Delete;
        fields.Controls.AddRange(new Control[] { Theme.Field("Bus", bus), Theme.Field("Route", route, 300), Theme.Field("Departure", dep), Theme.Field("Arrival", arr), save, delete });
        form.Controls.Add(fields); root.Controls.Add(form, 0, 0); root.Controls.Add(grid, 0, 1); Controls.Add(root);
        LoadLookups(); LoadData();
    }

    void LoadLookups()
    {
        try
        {
            bus.DataSource = ApiClient.GetData("trips.php?lookup=buses");
            bus.DisplayMember = "label";
            bus.ValueMember = "id";
            route.DataSource = ApiClient.GetData("trips.php?lookup=routes");
            route.DisplayMember = "label";
            route.ValueMember = "id";
        }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void LoadData()
    {
        try { grid.DataSource = ApiClient.GetData("trips.php"); }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void Save(object? s, EventArgs e)
    {
        if (arr.Value <= dep.Value) { MessageBox.Show("Arrival time must be after departure time.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning); return; }
        try
        {
            ApiClient.Post("trips.php", new { bus_id = bus.SelectedValue, route_id = route.SelectedValue, departure_time = dep.Value.ToString("yyyy-MM-dd HH:mm:ss"), arrival_time = arr.Value.ToString("yyyy-MM-dd HH:mm:ss") });
            LoadData();
        }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }

    void Delete(object? s, EventArgs e)
    {
        if (grid.CurrentRow == null) return;
        try { ApiClient.Delete("trips.php?id=" + grid.CurrentRow.Cells["id"].Value); LoadData(); }
        catch (Exception ex) { MessageBox.Show("API error: " + ex.Message, "Error", MessageBoxButtons.OK, MessageBoxIcon.Error); }
    }
}
