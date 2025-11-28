<!DOCTYPE html>
<html>
<head>
<title>Contract API-PHP-Native</title>
<style>
    body {
        font-family: "Poppins", "Segoe UI", sans-serif;
        background: linear-gradient(135deg, #e0f2fe, #f8fafc);
        color: #1e293b;
        margin: 0;
        padding: 40px;
    }
    h1 {
        text-align: center;
        font-size: 2.2rem;
        color: #0f172a;
        margin-bottom: 40px;
        letter-spacing: 1px;
        position: relative;
    }
    h1::after {
        content: "";
        display: block;
        width: 80px;
        height: 4px;
        background: #3b82f6;
        margin: 12px auto 0;
        border-radius: 2px;
    }
    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
    }
    th, td {
        padding: 16px 20px;
        text-align: left;
    }
    th {
        background: linear-gradient(90deg, #2563eb, #1d4ed8);
        color: #f8fafc;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 13px;
        letter-spacing: 1px;
    }
    td {
        border-bottom: 1px solid #e2e8f0;
        font-size: 15px;
        color: #0e0101ff;
    }
    tr:last-child td {
        border-bottom: none;
    }
    tr:hover td {
        background-color: #eff6ff;
    }
    /* === Responsive === */
    @media (max-width: 768px) {
        table, tr, td, th {
            display: block;
            width: 100%;
        }
        th {
            display: none;
        }
        td {
            padding: 12px 16px;
            border: none;
            border-bottom: 1px solid #e5e7eb;
            position: relative;
        }
        td::before {
            content: attr(data-label);
            font-weight: 600;
            text-transform: uppercase;
            color: #1e3a8a;
            display: block;
            margin-bottom: 6px;
            font-size: 13px;
        }
    }
    table:hover {
        box-shadow: 0 8px 20px rgba(37, 99, 235, 0.12);
        transition: 0.2s ease;
    }
</style>
</head>
<body>
<h1>Contract API-PHP-Native</h1>
<table border="1">
    <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Autentikasi</th>
        <th>Param/Body</th>
        <th>Response</th>
    </tr>
    <tr>
        <td>/api/v1/health</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{"status": "ok"}</td>
    </tr>
    <tr>
        <td>/api/v1/contract</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>contract</td>
    </tr>
    <tr>
        <td>/api/v1/auth/login</td>
        <td>POST</td>
        <td>-</td>
        <td>{email, password}</td>
        <td>{token}</td>
    </tr>
    <tr>
        <td>/api/v1/users</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>page, per_page</td>
        <td>{meta{...}, data{...}}</td>
    </tr>
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>{id}</td>
        <td>{id, name, email, role}</td>
    </tr>
    <tr>
        <td>/api/v1/users</td>
        <td>POST</td>
        <td>Bearer(admin)</td>
        <td>{id, name, email, role}</td>
        <td>Created (201)</td>
    </tr>
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>PUT</td>
        <td>Bearer(admin)</td>
        <td>{name?, email?, password?, role?}</td>
        <td>Updated (200)</td>
    </tr>
    <tr>
        <td>/api/v1/users/{id}</td>
        <td>DELETE</td>
        <td>Bearer(admin)</td>
        <td>{id}</td>
        <td>Delete (200)</td>
    </tr>
    <tr>
        <td>/api/v1/upload</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>{file}</td>
        <td>{filename url}</td>
    </tr>
    <tr>
      <td>/api/v1/version</td>
      <td>GET</td>
      <td>-</td>
      <td>-</td>
      <td>{version}</td>
    </tr>
</table>
</body>
</html>
