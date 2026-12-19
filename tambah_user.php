<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tambah User Baru</title>
  <style>
    * {
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f4f6f9;
      color: #333;
      margin: 0;
      padding: 40px 16px;
    }

    .card {
      max-width: 420px;
      margin: 0 auto;
      background: #ffffff;
      padding: 28px 32px;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.08);
    }

    h2 {
      margin: 0 0 22px;
      font-size: 20px;
      color: #1f2937;
    }

    .form-group {
      margin-bottom: 16px;
    }

    label {
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
      font-weight: 600;
      color: #374151;
    }

    input[type="text"],
    input[type="password"],
    select {
      width: 100%;
      padding: 10px 12px;
      font-size: 14px;
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      background-color: #fff;
      transition: border-color 0.2s, box-shadow 0.2s;
    }

    input[type="text"]:focus,
    input[type="password"]:focus,
    select:focus {
      outline: none;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .actions {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-top: 22px;
    }

    button[type="submit"] {
      background-color: #2563eb;
      color: #fff;
      border: none;
      padding: 10px 18px;
      font-size: 14px;
      font-weight: 600;
      border-radius: 6px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    button[type="submit"]:hover {
      background-color: #1d4ed8;
    }

    .btn-cancel {
      text-decoration: none;
      color: #4b5563;
      font-size: 14px;
      padding: 10px 12px;
      border-radius: 6px;
      transition: background-color 0.2s, color 0.2s;
    }

    .btn-cancel:hover {
      background-color: #f3f4f6;
      color: #111827;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>Form Pendaftaran User Baru</h2>

    <form action="proses_tambah.php" method="POST">
      <div class="form-group">
        <label for="input_username">Username</label>
        <input
          type="text"
          id="input_username"
          name="input_username"
          placeholder="Masukkan username"
          autocomplete="username"
          required
        >
      </div>

      <div class="form-group">
        <label for="input_password">Password</label>
        <input
          type="password"
          id="input_password"
          name="input_password"
          placeholder="Masukkan password"
          autocomplete="new-password"
          required
        >
      </div>

      <div class="form-group">
        <label for="input_role">Role / Peran</label>
        <select id="input_role" name="input_role">
          <option value="siswa">Siswa</option>
          <option value="guru">Guru</option>
        </select>
      </div>

      <div class="actions">
        <button type="submit">Simpan Data</button>
        <a href="data_users.php" class="btn-cancel">Batal</a>
      </div>
    </form>
  </div>
</body>
</html>
