using MySql.Data.MySqlClient;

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

        var form = Theme.Card();
        form.Dock = DockStyle.Fill;

        var fields = new FlowLayoutPanel { Dock = DockStyle.Fill, WrapContents = true, AutoScroll = true, BackColor = Theme.Surface };
        var save = Theme.Button("Add Trip"); save.Click += Save;
        var delete = Theme.DangerButton("Delete Selected"); delete.Click += Delete;

        fields.Controls.AddRange(new Control[] {
            Theme.Field("Bus", bus),
            Theme.Field("Route", route, 300),
            Theme.Field("Departure", dep),
            Theme.Field("Arrival", arr),
            save,
            delete
        });

        form.Controls.Add(fields);

        root.Controls.Add(form, 0, 0);
        root.Controls.Add(grid, 0, 1);
        Controls.Add(root);
        LoadLookups();
        LoadData();
    }

    void LoadLookups()
    {
        bus.DataSource = Database.Query("SELECT id, CONCAT(bus_number, ' - ', bus_name) label FROM buses WHERE status='active'");
        bus.DisplayMember = "label";
        bus.ValueMember = "id";
        route.DataSource = Database.Query("SELECT id, CONCAT(origin, ' to ', destination) label FROM routes");
        route.DisplayMember = "label";
        route.ValueMember = "id";
    }

	void LoadData()
	{
		grid.DataSource = Database.Query(@"
        SELECT
            t.id AS ID,
            b.bus_number AS Bus,
            CONCAT(r.origin, ' to ', r.destination) AS Route,
            t.departure_time AS Departure,
            t.arrival_time AS Arrival,
            b.total_seats AS `Total Seats`,
            (b.total_seats - COUNT(rs.id)) AS Available
        FROM trips t
        JOIN buses b ON t.bus_id = b.id
        JOIN routes r ON t.route_id = r.id
        LEFT JOIN reservations rs ON rs.trip_id = t.id
        GROUP BY 
            t.id,
            b.bus_number,
            r.origin,
            r.destination,
            t.departure_time,
            t.arrival_time,
            b.total_seats
        ORDER BY t.id DESC
    ");
	}
	void Save(object? s, EventArgs e) { Database.Execute("INSERT INTO trips(bus_id,route_id,departure_time,arrival_time) VALUES(@b,@r,@d,@a)", new MySqlParameter("@b", bus.SelectedValue), new MySqlParameter("@r", route.SelectedValue), new MySqlParameter("@d", dep.Value), new MySqlParameter("@a", arr.Value)); LoadData(); }
    void Delete(object? s, EventArgs e) { if (grid.CurrentRow == null) return; Database.Execute("DELETE FROM trips WHERE id=@id", new MySqlParameter("@id", grid.CurrentRow.Cells["id"].Value)); LoadData(); }
}
