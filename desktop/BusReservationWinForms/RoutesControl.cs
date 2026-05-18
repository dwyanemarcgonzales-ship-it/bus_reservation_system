using MySql.Data.MySqlClient;

namespace BusReservationWinForms;

public class RoutesControl : UserControl
{
    DataGridView grid = Theme.Grid();
    TextBox origin = Theme.Input("Origin"), destination = Theme.Input("Destination"), fare = Theme.Input("Fare");

    public RoutesControl()
    {
        var root = new TableLayoutPanel { Dock = DockStyle.Fill, RowCount = 2, Padding = new Padding(18), BackColor = Theme.Background };
        root.RowStyles.Add(new RowStyle(SizeType.Absolute, 135));
        root.RowStyles.Add(new RowStyle(SizeType.Percent, 100));

        var form = Theme.Card();
        form.Dock = DockStyle.Fill;

        var fields = new FlowLayoutPanel { Dock = DockStyle.Fill, WrapContents = true, AutoScroll = true, BackColor = Theme.Surface };
        var save = Theme.Button("Add Route"); save.Click += Save;
        var delete = Theme.DangerButton("Delete Selected"); delete.Click += Delete;

        fields.Controls.AddRange(new Control[] {
            Theme.Field("Origin", origin),
            Theme.Field("Destination", destination),
            Theme.Field("Fare", fare),
            save,
            delete
        });

        form.Controls.Add(fields);

        root.Controls.Add(form, 0, 0);
        root.Controls.Add(grid, 0, 1);
        Controls.Add(root);
        LoadData();
    }

    void LoadData() => grid.DataSource = Database.Query("SELECT * FROM routes ORDER BY id DESC");
    void Save(object? s, EventArgs e) { Database.Execute("INSERT INTO routes(origin,destination,fare) VALUES(@o,@d,@f)", new MySqlParameter("@o", origin.Text), new MySqlParameter("@d", destination.Text), new MySqlParameter("@f", fare.Text)); LoadData(); }
    void Delete(object? s, EventArgs e) { if (grid.CurrentRow == null) return; Database.Execute("DELETE FROM routes WHERE id=@id", new MySqlParameter("@id", grid.CurrentRow.Cells["id"].Value)); LoadData(); }
}
