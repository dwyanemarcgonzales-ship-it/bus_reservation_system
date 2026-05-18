using MySql.Data.MySqlClient;

namespace BusReservationWinForms;

public class BusesControl : UserControl
{
	DataGridView grid = Theme.Grid();

	TextBox number = Theme.Input("Bus Number"),
			name = Theme.Input("Bus Name"),
			seats = Theme.Input("Total Seats");

	ComboBox status = new()
	{
		Width = 230,
		DropDownStyle = ComboBoxStyle.DropDownList,
		Font = Theme.NormalFont
	};

	public BusesControl()
	{
		status.Items.AddRange(new[] { "active", "maintenance" });
		status.SelectedIndex = 0;

		var root = new TableLayoutPanel
		{
			Dock = DockStyle.Fill,
			RowCount = 2,
			Padding = new Padding(18),
			BackColor = Theme.Background
		};

		root.RowStyles.Add(new RowStyle(SizeType.Absolute, 135));
		root.RowStyles.Add(new RowStyle(SizeType.Percent, 100));

		var form = Theme.Card();
		form.Dock = DockStyle.Fill;

		var fields = new FlowLayoutPanel
		{
			Dock = DockStyle.Fill,
			WrapContents = true,
			AutoScroll = true,
			BackColor = Theme.Surface
		};

		var save = Theme.Button("Add Bus");
		save.Click += Save;

		var delete = Theme.DangerButton("Delete Selected");
		delete.Click += Delete;

		fields.Controls.AddRange(new Control[]
		{
			Theme.Field("Bus Number", number),
			Theme.Field("Bus Name", name),
			Theme.Field("Total Seats", seats),
			Theme.Field("Status", status),
			save,
			delete
		});

		form.Controls.Add(fields);

		root.Controls.Add(form, 0, 0);
		root.Controls.Add(grid, 0, 1);

		Controls.Add(root);

		LoadData();
	}

	void LoadData()
	{
		grid.DataSource = Database.Query(
			"SELECT * FROM buses ORDER BY id DESC"
		);
	}

	void Save(object? s, EventArgs e)
	{
		// Bus Number validation
		if (string.IsNullOrWhiteSpace(number.Text))
		{
			MessageBox.Show(
				"Bus Number is required.",
				"Validation Error",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			number.Focus();
			return;
		}

		// Bus Name validation
		// Bus Number validation
		if (string.IsNullOrWhiteSpace(number.Text))
		{
			MessageBox.Show(
				"Bus Number is required.",
				"Validation Error",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			number.Focus();
			return;
		}

		// Bus Number must contain BOTH letters and numbers
		bool hasLetter = number.Text.Any(char.IsLetter);
		bool hasNumber = number.Text.Any(char.IsDigit);

		if (!hasLetter || !hasNumber)
		{
			MessageBox.Show(
				"Bus Number must contain both letters and numbers.\n\nExample: BUS101 or AB123",
				"Invalid Bus Number",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			number.Focus();
			return;
		}
		// Seats validation
		if (string.IsNullOrWhiteSpace(seats.Text))
		{
			MessageBox.Show(
				"Total Seats is required.",
				"Validation Error",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			seats.Focus();
			return;
		}

		// Check numeric
		if (!int.TryParse(seats.Text, out int totalSeats))
		{
			MessageBox.Show(
				"Total Seats must be a valid number.",
				"Validation Error",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			seats.Focus();
			return;
		}

		// Check positive number
		if (totalSeats <= 0)
		{
			MessageBox.Show(
				"Total Seats must be greater than 0.",
				"Validation Error",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			seats.Focus();
			return;
		}

		// Save to database
		Database.Execute(
			"INSERT INTO buses(bus_number,bus_name,total_seats,status) VALUES(@n,@bn,@s,@st)",
			new MySqlParameter("@n", number.Text.Trim()),
			new MySqlParameter("@bn", name.Text.Trim()),
			new MySqlParameter("@s", totalSeats),
			new MySqlParameter("@st", status.Text)
		);

		MessageBox.Show(
			"Bus added successfully.",
			"Success",
			MessageBoxButtons.OK,
			MessageBoxIcon.Information
		);

		// Clear fields
		number.Clear();
		name.Clear();
		seats.Clear();
		status.SelectedIndex = 0;

		LoadData();
	}

	void Delete(object? s, EventArgs e)
	{
		if (grid.CurrentRow == null)
		{
			MessageBox.Show(
				"Please select a bus first.",
				"No Selection",
				MessageBoxButtons.OK,
				MessageBoxIcon.Warning
			);

			return;
		}

		if (MessageBox.Show(
				"Are you sure you want to delete this bus?",
				"Confirm Delete",
				MessageBoxButtons.YesNo,
				MessageBoxIcon.Question
			) == DialogResult.Yes)
		{
			Database.Execute(
				"DELETE FROM buses WHERE id=@id",
				new MySqlParameter("@id", grid.CurrentRow.Cells["id"].Value)
			);

			MessageBox.Show(
				"Bus deleted successfully.",
				"Deleted",
				MessageBoxButtons.OK,
				MessageBoxIcon.Information
			);

			LoadData();
		}
	}
}