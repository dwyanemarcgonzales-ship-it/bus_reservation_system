namespace BusReservationWinForms;

public class DashboardControl : UserControl
{
    public DashboardControl()
    {
        var root = Theme.Page();

        var layout = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            RowCount = 2,
            ColumnCount = 1,
            BackColor = Theme.Background
        };

        layout.RowStyles.Add(new RowStyle(SizeType.Absolute, 180));
        layout.RowStyles.Add(new RowStyle(SizeType.Percent, 100));

        var stats = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            ColumnCount = 4,
            BackColor = Theme.Background
        };

        for (int i = 0; i < 4; i++)
            stats.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 25));

        int col = 0;
        foreach (var table in new[] { "buses", "routes", "trips", "reservations" })
        {
            var count = GetCount(table).ToString();
            stats.Controls.Add(MetricCard(table.ToUpper(), count ?? "0"), col, 0);
            col++;
        }

        var info = Theme.Card();
        info.Dock = DockStyle.Fill;
        info.Controls.Add(new Label
        {
            Text = "Welcome to BusReserve",
            Dock = DockStyle.Top,
            Height = 42,
            Font = Theme.SectionFont,
            ForeColor = Theme.Text
        });
        info.Controls.Add(new Label
        {
            Text = "Use the sidebar to manage buses, routes, trips, and passenger reservations. All records are connected through the Bus Reservation API.",
            Dock = DockStyle.Top,
            Height = 60,
            Font = Theme.NormalFont,
            ForeColor = Theme.Muted
        });

        layout.Controls.Add(stats, 0, 0);
        layout.Controls.Add(info, 0, 1);
        root.Controls.Add(layout);
        Controls.Add(root);
    }

    int GetCount(string tableName)
    {
        try
        {
            var res = ApiClient.GetJson("dashboard.php");
            if (res.TryGetProperty("counts", out var counts) && counts.TryGetProperty(tableName, out var value))
                return value.GetInt32();
        }
        catch { }
        return 0;
    }

    Panel MetricCard(string label, string value)
    {
        var card = Theme.Card();
        card.Dock = DockStyle.Fill;
        card.Margin = new Padding(0, 0, 14, 14);

        card.Controls.Add(new Label
        {
            Text = label,
            ForeColor = Theme.Muted,
            Font = Theme.LabelFont,
            Dock = DockStyle.Top,
            Height = 28
        });

        card.Controls.Add(new Label
        {
            Text = value,
            ForeColor = Theme.Text,
            Font = new Font("Segoe UI", 28, FontStyle.Bold),
            Dock = DockStyle.Top,
            Height = 70
        });

        return card;
    }
}
