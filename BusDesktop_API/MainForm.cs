namespace BusReservationWinForms;

public class MainForm : Form
{
    Panel content = new Panel { Dock = DockStyle.Fill, BackColor = Theme.Background, Padding = new Padding(18) };

    Label pageTitle = new Label
    {
        Text = "Dashboard",
        Dock = DockStyle.Left,
        Width = 420,
        Font = Theme.TitleFont,
        ForeColor = Theme.Text,
        TextAlign = ContentAlignment.MiddleLeft
    };

    public MainForm()
    {
        Text = "Bus Reservation System";
        WindowState = FormWindowState.Maximized;
        MinimumSize = new Size(1200, 720);
        BackColor = Theme.Background;
        Font = Theme.NormalFont;

        var sidebar = new FlowLayoutPanel
        {
            Dock = DockStyle.Left,
            Width = 240,
            BackColor = Theme.Dark,
            FlowDirection = FlowDirection.TopDown,
            Padding = new Padding(18, 22, 18, 18),
            WrapContents = false
        };

        var logo = new Label
        {
            Text = "BusReserve",
            ForeColor = Color.White,
            Font = new Font("Segoe UI", 20, FontStyle.Bold),
            Width = 205,
            Height = 48
        };

        var sub = new Label
        {
            Text = "Management System",
            ForeColor = Color.FromArgb(148, 163, 184),
            Font = new Font("Segoe UI", 9, FontStyle.Bold),
            Width = 205,
            Height = 34
        };

        sidebar.Controls.Add(logo);
        sidebar.Controls.Add(sub);

        AddNav(sidebar, "Dashboard", () => LoadView("Dashboard", new DashboardControl()));
        AddNav(sidebar, "Buses", () => LoadView("Buses", new BusesControl()));
        AddNav(sidebar, "Routes", () => LoadView("Routes", new RoutesControl()));
        AddNav(sidebar, "Trips", () => LoadView("Trips", new TripsControl()));
        AddNav(sidebar, "Reservations", () => LoadView("Reservations", new ReservationsControl()));

        // LOGOUT BUTTON AFTER RESERVATIONS
        var logout = Theme.DangerButton("Logout");
        logout.Width = 205;
        logout.Height = 46;
        logout.Margin = new Padding(0, 18, 0, 0);
        logout.TextAlign = ContentAlignment.MiddleLeft;
        logout.Padding = new Padding(16, 0, 0, 0);
        logout.Click += Logout;
        sidebar.Controls.Add(logout);

        var header = new Panel
        {
            Dock = DockStyle.Top,
            Height = 82,
            BackColor = Theme.Background,
            Padding = new Padding(18, 8, 18, 8)
        };

        var refresh = Theme.Button("Refresh");
        refresh.Width = 120;
        refresh.Anchor = AnchorStyles.Top | AnchorStyles.Right;
        refresh.Top = 22;
        refresh.Left = 900;
        refresh.Click += (_, _) => LoadView(pageTitle.Text, CreateCurrentView(pageTitle.Text));

        header.Resize += (_, _) => refresh.Left = header.ClientSize.Width - refresh.Width - 18;

        header.Controls.Add(pageTitle);
        header.Controls.Add(refresh);

        Controls.Add(content);
        Controls.Add(header);
        Controls.Add(sidebar);

        LoadView("Dashboard", new DashboardControl());
    }

    Control CreateCurrentView(string name)
    {
        return name switch
        {
            "Buses" => new BusesControl(),
            "Routes" => new RoutesControl(),
            "Trips" => new TripsControl(),
            "Reservations" => new ReservationsControl(),
            _ => new DashboardControl()
        };
    }

    void AddNav(FlowLayoutPanel sidebar, string text, Action action)
    {
        var btn = Theme.NavButton(text);
        btn.Click += (s, e) => action();
        sidebar.Controls.Add(btn);
    }

    void LoadView(string title, Control view)
    {
        pageTitle.Text = title;
        content.Controls.Clear();
        view.Dock = DockStyle.Fill;
        content.Controls.Add(view);
    }

    void Logout(object? sender, EventArgs e)
    {
        var result = MessageBox.Show(
            "Are you sure you want to logout?",
            "Confirm Logout",
            MessageBoxButtons.YesNo,
            MessageBoxIcon.Question
        );

        if (result == DialogResult.Yes)
        {
            Hide();
            new LoginForm().ShowDialog();
            Close();
        }
    }
}
