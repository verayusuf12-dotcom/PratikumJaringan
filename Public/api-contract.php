<style>
 body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #2ecc71; 
        color: #333;
        margin: 40px;
    }
    h1 {
        text-align: center;
        color: #145a32; 
        margin-bottom: 25px;
    }
    table {
        border-collapse: collapse;
        width: 90%;
        margin: auto;
        background: #ffffff;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        border-radius: 10px;
        overflow: hidden;
    }
    th {
        background-color: #1e8449; 
        color: white;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 12px;
    }

    td {
        padding: 10px 14px;
        border-bottom: 2px solid #ddd;
        text-align: center;
    }

    tr:hover {
        background-color: #eafaf1; 
    }

    tr:last-child td {
        border-bottom: none;
    }

    @media (max-width: 600px) {
        table, tr, td, th {
            display: block;
            width: 100%;
        }
        th {
            position: sticky;
            top: 0;
        }
    }
</style>

<h1>API Contract</h1>
<table border="0">
    <tr>
        <th>Endpoint</th>
        <th>Method</th>
        <th>Autentikasi</th>
        <th>Params / Body</th>
        <th>Respon</th>
    </tr>

    <tr>
        <td>/api/v1/health</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{status: "ok"}</td>
    </tr>

    <tr>
        <td>/api/v1/contract</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{contract}</td>
    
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
        <td>Meta{...}, Data{...}</td>
    </tr>

    <tr>
        <td>/api/v1/users/{id}</td>
        <td>GET</td>
        <td>Bearer</td>
        <td>{id}</td>
        <td>{id, name, email, role, ...}</td>
    </tr>

    <tr>
        <td>/api/v1/users</td>
        <td>POST</td>
        <td>Bearer (admin)</td>
        <td>{name, email, password, role}</td>
        <td>Created (201)</td>
    </tr>

    <tr>
        <td>/api/v1/users/{id}</td>
        <td>PUT</td>
        <td>Bearer (admin)</td>
        <td>{name?, email?, password?, role?}</td>
        <td>Updated (200)</td>
    </tr>

    <tr>
        <td>/api/v1/users/{id}</td>
        <td>DELETE</td>
        <td>Bearer (admin)</td>
        <td>{id}</td>
        <td>Deleted (200)</td>
    </tr>

    <tr>
        <td>/api/v1/upload</td>
        <td>POST</td>
        <td>Bearer</td>
        <td>{file}</td>
        <td>{filename, url}</td>
    </tr>

    <tr>
        <td>/api/v1/version</td>
        <td>GET</td>
        <td>-</td>
        <td>-</td>
        <td>{version}</td>
    </tr>

</table>