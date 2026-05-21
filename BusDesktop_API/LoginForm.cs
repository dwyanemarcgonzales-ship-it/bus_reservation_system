namespace BusReservationWinForms;

public class LoginForm : Form
{
    TextBox username = Theme.Input("Username");
    TextBox password = Theme.Input("Password");

    public LoginForm()
    {
        Text = "Bus Reservation System - Login";
        Width = 1050;
        Height = 650;
        MinimumSize = new Size(1050, 650);
        StartPosition = FormStartPosition.CenterScreen;
        BackColor = Color.FromArgb(226, 232, 240);
        Font = Theme.NormalFont;

        password.UseSystemPasswordChar = true;
        username.Text = "admin";
        password.Text = "admin123";

        var root = new TableLayoutPanel
        {
            Dock = DockStyle.Fill,
            ColumnCount = 2,
            RowCount = 1,
            Padding = new Padding(44),
            BackColor = Color.FromArgb(226, 232, 240)
        };

        root.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 54));
        root.ColumnStyles.Add(new ColumnStyle(SizeType.Percent, 46));

        var left = new Panel
        {
            Dock = DockStyle.Fill,
            BackColor = Color.FromArgb(15, 23, 42),
            Padding = new Padding(44)
        };

        var brand = new Label
        {
            Text = "BusReserve",
            ForeColor = Color.White,
            Font = new Font("Segoe UI", 36, FontStyle.Bold),
            Dock = DockStyle.Top,
            Height = 82
        };

        var tagline = new Label
        {
            Text = "Smart Bus Reservation Management",
            ForeColor = Color.FromArgb(191, 219, 254),
            Font = new Font("Segoe UI", 16, FontStyle.Bold),
            Dock = DockStyle.Top,
            Height = 55
        };

        var description = new Label
        {
            Text = "Manage buses, routes, trips, passenger reservations, fare fees, payment status, and ticket printing in one desktop dashboard.",
            ForeColor = Color.FromArgb(203, 213, 225),
            Font = new Font("Segoe UI", 11, FontStyle.Regular),
            Dock = DockStyle.Top,
            Height = 95
        };

        var features = new Label
        {
            Text = "✓ Trip scheduling\n✓ Seat reservation checking\n✓ Paid ticket printing\n✓ API connected system",
            ForeColor = Color.White,
            Font = new Font("Segoe UI", 12, FontStyle.Regular),
            Dock = DockStyle.Top,
            Height = 140
        };

        var badge = new Label
        {
            Text = "C# Windows Forms + API",
            ForeColor = Color.White,
            BackColor = Color.FromArgb(37, 99, 235),
            Font = new Font("Segoe UI", 10, FontStyle.Bold),
            TextAlign = ContentAlignment.MiddleCenter,
            Width = 250,
            Height = 42,
            Top = 410,
            Left = 44
        };

        left.Controls.Add(badge);
        left.Controls.Add(features);
        left.Controls.Add(description);
        left.Controls.Add(tagline);
        left.Controls.Add(brand);

        var cardOuter = new Panel
        {
            Dock = DockStyle.Fill,
            BackColor = Color.White,
            Padding = new Padding(48)
        };

        var title = new Label
        {
            Text = "Welcome Back",
            ForeColor = Theme.Text,
            Font = new Font("Segoe UI", 28, FontStyle.Bold),
            Dock = DockStyle.Top,
            Height = 64
        };

        var subtitle = new Label
        {
            Text = "Login to continue to your dashboard",
            ForeColor = Theme.Muted,
            Font = new Font("Segoe UI", 11, FontStyle.Regular),
            Dock = DockStyle.Top,
            Height = 42
        };

        var hint = new Label
        {
            Text = "Default login: admin / admin123",
            ForeColor = Theme.Primary,
            Font = new Font("Segoe UI", 9, FontStyle.Bold),
            Dock = DockStyle.Top,
            Height = 34
        };

        var formPanel = new FlowLayoutPanel
        {
            Dock = DockStyle.Top,
            FlowDirection = FlowDirection.TopDown,
            WrapContents = false,
            Height = 260,
            Padding = new Padding(0, 18, 0, 0),
            BackColor = Color.White
        };

        username.Width = 340;
        username.Height = 36;
        password.Width = 340;
        password.Height = 36;

        var loginButton = Theme.Button("Login");
        loginButton.Width = 340;
        loginButton.Height = 48;
        loginButton.Margin = new Padding(6, 16, 6, 6);
        loginButton.Click += Login;

        var exitButton = Theme.DangerButton("Exit");
        exitButton.Width = 340;
        exitButton.Height = 44;
        exitButton.Margin = new Padding(6, 6, 6, 6);
        exitButton.Click += (_, _) => Close();

        formPanel.Controls.Add(Theme.Field("Username", username, 352));
        formPanel.Controls.Add(Theme.Field("Password", password, 352));
        formPanel.Controls.Add(loginButton);
        formPanel.Controls.Add(exitButton);

        cardOuter.Controls.Add(formPanel);
        cardOuter.Controls.Add(hint);
        cardOuter.Controls.Add(subtitle);
        cardOuter.Controls.Add(title);

        root.Controls.Add(left, 0, 0);
        root.Controls.Add(cardOuter, 1, 0);
        Controls.Add(root);

        AcceptButton = loginButton;
    }

    private void Login(object? sender, EventArgs e)
    {
        if (string.IsNullOrWhiteSpace(username.Text))
        {
            MessageBox.Show("Username is required.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            username.Focus();
            return;
        }

        if (string.IsNullOrWhiteSpace(password.Text))
        {
            MessageBox.Show("Password is required.", "Validation Error", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            password.Focus();
            return;
        }

        try
        {
            if (!ApiClient.CheckHealth(out string healthMessage))
            {
                MessageBox.Show("API connection failed. Please start BusAPI first.\n\n" + healthMessage, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
                return;
            }

            if (ApiClient.Login(username.Text.Trim(), password.Text))
            {
                Hide();
                new MainForm().ShowDialog();
                Close();
            }
            else
            {
                MessageBox.Show("Invalid username or password.", "Login Failed", MessageBoxButtons.OK, MessageBoxIcon.Warning);
            }
        }
        catch (Exception ex)
        {
            MessageBox.Show("API connection/login failed. Please start BusAPI first.\n\n" + ex.Message, "Connection Error", MessageBoxButtons.OK, MessageBoxIcon.Error);
        }
    }
}
