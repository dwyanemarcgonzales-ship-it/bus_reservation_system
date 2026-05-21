using System.Data;
using System.Net.Http.Json;
using System.Text;
using System.Text.Json;

namespace BusReservationWinForms;

public static class ApiClient
{
    public static string BaseUrl = "http://localhost:5000/api/";
    static readonly HttpClient client = new HttpClient { Timeout = TimeSpan.FromSeconds(5) };

    public static bool CheckHealth(out string message)
    {
        try
        {
            var json = client.GetStringAsync(BaseUrl + "health.php").GetAwaiter().GetResult();
            using var doc = JsonDocument.Parse(json);
            bool ok = doc.RootElement.TryGetProperty("success", out var s) && s.GetBoolean();
            message = ok ? "API Running" : json;
            return ok;
        }
        catch (Exception ex)
        {
            message = "API is not running. Expected: " + BaseUrl + "health.php\n\n" + ex.Message;
            return false;
        }
    }

    public static bool Login(string username, string password)
    {
        var res = Send("auth.php", HttpMethod.Post, new { username, password });
        return res.TryGetProperty("success", out var s) && s.GetBoolean();
    }

    public static DataTable GetData(string endpoint)
    {
        var res = GetJson(endpoint);
        if (!res.TryGetProperty("data", out var data)) return new DataTable();

        if (data.ValueKind == JsonValueKind.Array) return ToDataTable(data);
        if (data.ValueKind == JsonValueKind.Object)
        {
            using var doc = JsonDocument.Parse("[" + data.GetRawText() + "]");
            return ToDataTable(doc.RootElement);
        }
        return new DataTable();
    }

    public static JsonElement GetJson(string endpoint)
    {
        var json = client.GetStringAsync(BaseUrl + endpoint).GetAwaiter().GetResult();
        var doc = JsonDocument.Parse(json);
        var root = doc.RootElement.Clone();
        doc.Dispose();
        if (root.TryGetProperty("success", out var s) && !s.GetBoolean())
        {
            string msg = root.TryGetProperty("message", out var m) ? m.GetString() ?? "API error" : "API error";
            throw new Exception(msg);
        }
        return root;
    }

    public static JsonElement Send(string endpoint, HttpMethod method, object? data = null)
    {
        var req = new HttpRequestMessage(method, BaseUrl + endpoint);
        if (data != null)
        {
            string jsonBody = JsonSerializer.Serialize(data);
            req.Content = new StringContent(jsonBody, Encoding.UTF8, "application/json");
        }

        var resp = client.SendAsync(req).GetAwaiter().GetResult();
        string body = resp.Content.ReadAsStringAsync().GetAwaiter().GetResult();

        JsonDocument doc;
        try { doc = JsonDocument.Parse(body); }
        catch { throw new Exception(body); }

        var root = doc.RootElement.Clone();
        doc.Dispose();

        if (!resp.IsSuccessStatusCode || (root.TryGetProperty("success", out var s) && !s.GetBoolean()))
        {
            string msg = root.TryGetProperty("message", out var m) ? m.GetString() ?? "API error" : "API error";
            throw new Exception(msg);
        }
        return root;
    }

    public static void Post(string endpoint, object data) => Send(endpoint, HttpMethod.Post, data);
    public static void Put(string endpoint, object data) => Send(endpoint, HttpMethod.Put, data);
    public static void Delete(string endpoint) => Send(endpoint, HttpMethod.Delete);

    static DataTable ToDataTable(JsonElement array)
    {
        var table = new DataTable();
        foreach (var row in array.EnumerateArray())
        {
            if (row.ValueKind != JsonValueKind.Object) continue;
            foreach (var prop in row.EnumerateObject())
            {
                if (!table.Columns.Contains(prop.Name)) table.Columns.Add(prop.Name);
            }
        }
        foreach (var row in array.EnumerateArray())
        {
            var dr = table.NewRow();
            foreach (var prop in row.EnumerateObject())
            {
                dr[prop.Name] = prop.Value.ValueKind switch
                {
                    JsonValueKind.Null => DBNull.Value,
                    JsonValueKind.Number => prop.Value.ToString(),
                    JsonValueKind.String => prop.Value.GetString() ?? "",
                    JsonValueKind.True => "true",
                    JsonValueKind.False => "false",
                    _ => prop.Value.ToString()
                };
            }
            table.Rows.Add(dr);
        }
        return table;
    }
}
