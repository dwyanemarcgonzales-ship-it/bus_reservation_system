using System.Drawing;
using System.Windows.Forms;

namespace BusReservationWinForms;

public static class Theme
{
    public static readonly Color Primary = Color.FromArgb(37, 99, 235);
    public static readonly Color PrimaryDark = Color.FromArgb(29, 78, 216);
    public static readonly Color Dark = Color.FromArgb(15, 23, 42);
    public static readonly Color DarkSoft = Color.FromArgb(30, 41, 59);
    public static readonly Color Background = Color.FromArgb(241, 245, 249);
    public static readonly Color Surface = Color.White;
    public static readonly Color Text = Color.FromArgb(15, 23, 42);
    public static readonly Color Muted = Color.FromArgb(100, 116, 139);
    public static readonly Color Border = Color.FromArgb(226, 232, 240);
    public static readonly Color Danger = Color.FromArgb(220, 38, 38);
    public static readonly Color Success = Color.FromArgb(22, 163, 74);

    public static readonly Font TitleFont = new Font("Segoe UI", 24, FontStyle.Bold);
    public static readonly Font SectionFont = new Font("Segoe UI", 15, FontStyle.Bold);
    public static readonly Font LabelFont = new Font("Segoe UI", 9, FontStyle.Bold);
    public static readonly Font NormalFont = new Font("Segoe UI", 10, FontStyle.Regular);
    public static readonly Font ButtonFont = new Font("Segoe UI", 9, FontStyle.Bold);

    public static Button Button(string text)
    {
        return new Button
        {
            Text = text,
            BackColor = Primary,
            ForeColor = Color.White,
            FlatStyle = FlatStyle.Flat,
            Height = 40,
            Width = 145,
            Margin = new Padding(6),
            Font = ButtonFont,
            Cursor = Cursors.Hand
        }.NoBorder();
    }

    public static Button DangerButton(string text)
    {
        return new Button
        {
            Text = text,
            BackColor = Danger,
            ForeColor = Color.White,
            FlatStyle = FlatStyle.Flat,
            Height = 40,
            Width = 145,
            Margin = new Padding(6),
            Font = ButtonFont,
            Cursor = Cursors.Hand
        }.NoBorder();
    }

    public static Button NavButton(string text)
    {
        return new Button
        {
            Text = text,
            Width = 205,
            Height = 46,
            FlatStyle = FlatStyle.Flat,
            BackColor = DarkSoft,
            ForeColor = Color.White,
            Font = ButtonFont,
            TextAlign = ContentAlignment.MiddleLeft,
            Padding = new Padding(16, 0, 0, 0),
            Margin = new Padding(0, 0, 0, 8),
            Cursor = Cursors.Hand
        }.NoBorder();
    }

    public static TextBox Input(string placeholder)
    {
        return new TextBox
        {
            PlaceholderText = placeholder,
            Height = 34,
            Width = 240,
            Margin = new Padding(6),
            Font = NormalFont,
            BorderStyle = BorderStyle.FixedSingle
        };
    }

    public static Label Title(string text)
    {
        return new Label
        {
            Text = text,
            Font = TitleFont,
            ForeColor = Text,
            Height = 56,
            Dock = DockStyle.Top
        };
    }

    public static Panel Field(string label, Control control, int width = 260)
    {
        control.Width = width - 12;
        control.Height = control is ComboBox ? 34 : control.Height;
        control.Margin = new Padding(6, 2, 6, 6);

        var panel = new Panel
        {
            Width = width,
            Height = 74,
            Margin = new Padding(6),
            BackColor = Surface
        };

        panel.Controls.Add(new Label
        {
            Text = label,
            Font = LabelFont,
            ForeColor = Muted,
            Dock = DockStyle.Top,
            Height = 24
        });

        control.Top = 28;
        control.Left = 0;
        panel.Controls.Add(control);
        return panel;
    }

    public static Panel Card()
    {
        return new Panel
        {
            BackColor = Surface,
            Padding = new Padding(16),
            Margin = new Padding(0)
        };
    }

    public static DataGridView Grid()
    {
        var grid = new DataGridView
        {
            Dock = DockStyle.Fill,
            ReadOnly = true,
            AutoSizeColumnsMode = DataGridViewAutoSizeColumnsMode.Fill,
            AllowUserToAddRows = false,
            AllowUserToDeleteRows = false,
            RowHeadersVisible = false,
            BackgroundColor = Surface,
            BorderStyle = BorderStyle.None,
            GridColor = Border,
            SelectionMode = DataGridViewSelectionMode.FullRowSelect,
            MultiSelect = false,
            EnableHeadersVisualStyles = false
        };

        grid.ColumnHeadersDefaultCellStyle.BackColor = Color.FromArgb(248, 250, 252);
        grid.ColumnHeadersDefaultCellStyle.ForeColor = Muted;
        grid.ColumnHeadersDefaultCellStyle.Font = LabelFont;
        grid.ColumnHeadersHeight = 40;
        grid.DefaultCellStyle.Font = NormalFont;
        grid.DefaultCellStyle.ForeColor = Text;
        grid.DefaultCellStyle.SelectionBackColor = Color.FromArgb(219, 234, 254);
        grid.DefaultCellStyle.SelectionForeColor = Text;
        grid.RowTemplate.Height = 38;
        grid.AlternatingRowsDefaultCellStyle.BackColor = Color.FromArgb(248, 250, 252);

        return grid;
    }

    public static Label SectionTitle(string text)
    {
        return new Label
        {
            Text = text,
            Font = SectionFont,
            ForeColor = Text,
            Dock = DockStyle.Top,
            Height = 38
        };
    }

    public static Panel Page()
    {
        return new Panel
        {
            Dock = DockStyle.Fill,
            BackColor = Background,
            Padding = new Padding(18)
        };
    }

    public static T NoBorder<T>(this T button) where T : Button
    {
        button.FlatAppearance.BorderSize = 0;
        return button;
    }
}
