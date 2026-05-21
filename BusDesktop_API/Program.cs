using System;
using System.Windows.Forms;

namespace BusReservationWinForms;

internal static class Program
{
    [STAThread]
    static void Main()
    {
        ApplicationConfiguration.Initialize();

        if (!ApiClient.CheckHealth(out string message))
        {
            MessageBox.Show(
                "API connection failed. Please start BusAPI first.\n\n" + message,
                "Connection Error",
                MessageBoxButtons.OK,
                MessageBoxIcon.Error
            );
            return;
        }

        Application.Run(new LoginForm());
    }
}
