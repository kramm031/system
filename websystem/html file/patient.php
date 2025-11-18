<?php
<?php
// Patient page (converted from patient.html). Uses the reusable PHP nav include.
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Healthfort — Patient Records</title>
  <link rel="stylesheet" href="../css/styles.css">
</head>
<body class="patients">
  <div class="app-layout container">
    <aside class="sidebar" aria-label="Primary">
      <div class="brand">
        <div class="mark">HF</div>
        <div>
          <div style="font-weight:700">Healthfort</div>
          <div style="font-size:12px;color:var(--muted)">Lying-In Clinic</div>
        </div>
      </div>

      <?php include __DIR__ . '/../includes/nav.php'; ?>

      <div style="margin-top:auto;font-size:13px;color:var(--muted)">
        App version <strong>Local • Client</strong><br>
        <a href="#" style="color:var(--accent)">About Healthfort</a>
      </div>
    </aside>

    <main class="main" aria-live="polite">
      <div class="topbar" role="region" aria-label="Top bar">
        <div class="left">
          <img src="../assets/logo.png" alt="logo" style="height:36px;margin-right:8px">
          <div>
            <div style="font-weight:700">Patient Records</div>
            <div style="font-size:12px;color:var(--muted)">Manage patient details and history</div>
          </div>
        </div>
        <div class="icons">
          <button class="btn-ghost-soft" id="btn-new">New Patient</button>
          <a class="btn btn-primary" href="login.php">Sign out</a>
        </div>
      </div>

      <section style="display:flex;gap:18px;align-items:flex-start">
        <div style="width:44%;min-width:320px">
          <div style="display:flex;gap:8px;align-items:center;margin-bottom:12px">
            <input id="search" type="search" placeholder="Search patient name, ID or phone" style="flex:1;padding:10px;border-radius:10px;border:1px solid #e6eef0">
            <select id="filter" style="padding:10px;border-radius:10px;border:1px solid #e6eef0">
              <option value="all">All</option>
              <option value="pregnant">Pregnant</option>
              <option value="postnatal">Postnatal</option>
            </select>
          </div>

          <div style="background:var(--card-bg);border-radius:12px;padding:12px;box-shadow:0 8px 20px rgba(11,7,30,0.04);max-height:560px;overflow:auto">
            <ul id="patient-list" style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:8px"></ul>
          </div>
        </div>

        <aside id="detail" style="flex:1;background:var(--card-bg);border-radius:12px;padding:18px;box-shadow:0 8px 20px rgba(11,7,30,0.04);min-height:320px">
          <div id="empty" style="color:var(--muted)">Select a patient to view details</div>

          <div id="patient-detail" style="display:none">
            <div style="display:flex;justify-content:space-between;align-items:center">
              <div>
                <h3 id="detail-name" style="margin:0 0 6px">—</h3>
                <div id="detail-id" style="color:var(--muted);font-size:13px">ID —</div>
              </div>
              <div>
                <button id="edit-btn" class="btn-ghost-soft" style="margin-right:8px">Edit</button>
                <button id="print-btn" class="btn btn-primary">Print</button>
              </div>
            </div>

            <hr style="margin:12px 0;border:none;border-top:1px solid #f0f0f5">

            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:12px">
              <div>
                <strong>Age</strong>
                <div id="detail-age" style="color:var(--muted)">—</div>
              </div>
              <div>
                <strong>Phone</strong>
                <div id="detail-phone" style="color:var(--muted)">—</div>
              </div>

              <div style="grid-column:1 / -1">
                <strong>Address</strong>
                <div id="detail-address" style="color:var(--muted)">—</div>
              </div>

              <div style="grid-column:1 / -1">
                <strong>Notes & History</strong>
                <div id="detail-notes" style="color:var(--muted);margin-top:6px">—</div>
              </div>
            </div>

            <div style="margin-top:14px;display:flex;gap:10px;flex-wrap:wrap">
              <button id="new-appointment" class="btn btn-primary">New Appointment</button>
              <button id="add-note" class="btn-ghost-soft">Add Note</button>
            </div>
          </div>
        </aside>
      </section>
    </main>
  </div>

  <script src="../js/patient.js"></script>
</body>
</html>