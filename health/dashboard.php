<?php
// dashboard.php (fixed, safe version)
// Backup your old file first: dashboard.php.bak

session_start();
if(!isset($_SESSION['staff'])) header('Location: login.php');
include 'config/db.php';

// ---------- Stats ----------
$total_patients = (int) ($conn->query("SELECT COUNT(*) AS total FROM patients")->fetch_assoc()['total'] ?? 0);
$total_prenatal = (int) ($conn->query("SELECT COUNT(*) AS total FROM prenatal")->fetch_assoc()['total'] ?? 0);
$total_postnatal = (int) ($conn->query("SELECT COUNT(*) AS total FROM postnatal")->fetch_assoc()['total'] ?? 0);
$total_consult = (int) ($conn->query("SELECT COUNT(*) AS total FROM consultations")->fetch_assoc()['total'] ?? 0);
$total_staff = (int) ($conn->query("SELECT COUNT(*) AS total FROM staffs")->fetch_assoc()['total'] ?? 0);

// Today's appointments count
$today = date('Y-m-d');
$today_appt_q = (int) ($conn->query("SELECT COUNT(*) AS total FROM appointments WHERE appoint_date = '$today'")->fetch_assoc()['total'] ?? 0);

// ---------- Does appointments table have staff_id? (safe check) ----------
$has_staff_id = false;
$colCheck = $conn->query("SHOW COLUMNS FROM appointments LIKE 'staff_id'");
if($colCheck && $colCheck->num_rows > 0){
    $has_staff_id = true;
}

// ---------- Today's schedule (appointments for today) ----------
if($has_staff_id){
    // appointments table has staff_id: return patient + staff info
    $schedule_sql = "
      SELECT a.*, p.name AS patient_name, s.name AS staff_name, s.position AS staff_pos
      FROM appointments a
      LEFT JOIN patients p ON a.patient_id = p.id
      LEFT JOIN staffs s ON a.staff_id = s.id
      WHERE a.appoint_date = '$today'
      ORDER BY a.appoint_time ASC
    ";
} else {
    // no staff_id — return patient info only
    $schedule_sql = "
      SELECT a.*, p.name AS patient_name
      FROM appointments a
      LEFT JOIN patients p ON a.patient_id = p.id
      WHERE a.appoint_date = '$today'
      ORDER BY a.appoint_time ASC
    ";
}
$schedule_res = $conn->query($schedule_sql);

// ---------- Alerts (patients with missing or old prenatal) ----------
$no_prenatal_cnt = (int) ($conn->query("
  SELECT COUNT(*) AS total
  FROM patients p
  LEFT JOIN (
    SELECT patient_id, MAX(date_created) AS last_visit
    FROM prenatal
    GROUP BY patient_id
  ) pv ON p.id = pv.patient_id
  WHERE pv.last_visit IS NULL
")->fetch_assoc()['total'] ?? 0);

$old_prenatal_cnt = (int) ($conn->query("
  SELECT COUNT(*) AS total
  FROM patients p
  LEFT JOIN (
    SELECT patient_id, MAX(date_created) AS last_visit
    FROM prenatal
    GROUP BY patient_id
  ) pv ON p.id = pv.patient_id
  WHERE pv.last_visit IS NOT NULL
    AND pv.last_visit < DATE_SUB(CURDATE(), INTERVAL 90 DAY)
")->fetch_assoc()['total'] ?? 0);

// ---------- Recent activity (union) ----------
$recent_activities = [];
$q = "
  SELECT created_at AS dt, CONCAT('Patient added: ', name) AS msg FROM patients
  UNION ALL
  SELECT date_created AS dt, CONCAT('Prenatal added for patient_id ', patient_id) AS msg FROM prenatal
  UNION ALL
  SELECT date_created AS dt, CONCAT('Postnatal added for patient_id ', patient_id) AS msg FROM postnatal
  UNION ALL
  SELECT created_at AS dt, CONCAT('Consultation for patient_id ', patient_id) AS msg FROM consultations
  UNION ALL
  SELECT created_at AS dt, CONCAT('Appointment for patient_id ', patient_id) AS msg FROM appointments
  ORDER BY dt DESC
  LIMIT 12
";
$res = $conn->query($q);
if($res){
    while($r = $res->fetch_assoc()){
        $recent_activities[] = $r;
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Dashboard — Lying-In Clinic</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    .stats-row{display:flex;gap:16px;flex-wrap:wrap;margin-bottom:18px}
    .stat-card{flex:1;min-width:170px;background:#fff;padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(16,24,40,0.06)}
    .stat-card h4{margin:0;color:#6b7280;font-weight:600}
    .stat-card .value{font-size:30px;font-weight:800;margin-top:6px}
    .layout{display:flex;gap:18px;max-width:1200px;margin:22px auto}
    .left{flex:2}
    .right{flex:1}
    .card{background:#fff;padding:14px;border-radius:12px;box-shadow:0 6px 18px rgba(16,24,40,0.06);margin-bottom:12px}
    .schedule-item{padding:8px;border-bottom:1px dashed #eee}
    .alert-item{padding:8px;border-bottom:1px solid #fff;background:#fff9f0;border-left:4px solid #ffb020;margin-bottom:8px}
    .recent-list li{padding:8px;border-bottom:1px solid #f1f1f1}
    .clinic-info{font-size:14px;color:#6b7280}
  </style>
</head>
<body>
<?php include 'sidebar.php'; ?>

<div class="content">
  <h1 style="margin:0 0 12px">Dashboard</h1>

  <!-- Top stats -->
  <div class="stats-row">
    <div class="stat-card">
      <h4>Total Patients</h4>
      <div class="value"><?= $total_patients ?></div>
    </div>

    <div class="stat-card">
      <h4>Total Prenatal Visits</h4>
      <div class="value"><?= $total_prenatal ?></div>
    </div>

    <div class="stat-card">
      <h4>Total Postnatal Visits</h4>
      <div class="value"><?= $total_postnatal ?></div>
    </div>

    <div class="stat-card">
      <h4>Total Consultations</h4>
      <div class="value"><?= $total_consult ?></div>
    </div>

    <div class="stat-card">
      <h4>Today's Appointments</h4>
      <div class="value"><?= $today_appt_q ?></div>
    </div>

    <div class="stat-card">
      <h4>Total Staff</h4>
      <div class="value"><?= $total_staff ?></div>
    </div>
  </div>

  <div class="layout">
    <!-- LEFT -->
    <div class="left">
      <div class="card">
        <h3 style="margin-top:0">Today's Schedule (<?= date('F j, Y') ?>)</h3>
        <?php if($schedule_res && $schedule_res->num_rows): ?>
          <?php while($r = $schedule_res->fetch_assoc()): ?>
            <div class="schedule-item">
              <?php if(!empty($r['appoint_time'])): ?>
                <strong><?= date('g:i A', strtotime($r['appoint_time'])) ?></strong>
                &nbsp;–&nbsp;
              <?php endif; ?>
              <?= htmlspecialchars($r['patient_name'] ?? 'Unknown patient') ?>
              <?php if(isset($r['staff_name']) && !empty($r['staff_name'])): ?>
                &nbsp;–&nbsp;<em><?= htmlspecialchars($r['staff_pos']) ?> <?= htmlspecialchars($r['staff_name']) ?></em>
              <?php endif; ?>
              <div class="small" style="color:#6b7280"><?= htmlspecialchars($r['service'] ?? '') ?></div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p class="small">No appointments scheduled for today.</p>
        <?php endif; ?>
      </div>

      <div class="card" style="margin-top:12px">
        <h3 style="margin-top:0">Recent Activity</h3>
        <ul class="recent-list" style="list-style:none;padding:0;margin:0">
          <?php if(count($recent_activities)): ?>
            <?php foreach($recent_activities as $act): ?>
              <li>
                <div style="font-size:13px;color:#374151"><?= htmlspecialchars($act['msg']) ?></div>
                <div style="font-size:12px;color:#6b7280"><?= date('M j, Y g:i A', strtotime($act['dt'])) ?></div>
              </li>
            <?php endforeach; ?>
          <?php else: ?>
            <li class="small">No recent activity.</li>
          <?php endif; ?>
        </ul>
      </div>
    </div>

    <!-- RIGHT -->
    <aside class="right">
      <div class="card">
        <h3 style="margin-top:0">Clinic Alerts</h3>
        <?php if($no_prenatal_cnt>0): ?>
          <div class="alert-item">
            <strong><?= $no_prenatal_cnt ?> patients</strong> have <strong>no prenatal records</strong>.
          </div>
        <?php endif; ?>

        <?php if($old_prenatal_cnt>0): ?>
          <div class="alert-item">
            <strong><?= $old_prenatal_cnt ?> patients</strong> have prenatal visits older than <strong>90 days</strong>.
          </div>
        <?php endif; ?>

        <?php if($no_prenatal_cnt==0 && $old_prenatal_cnt==0): ?>
          <p class="small">No alerts. All patients have recent prenatal records.</p>
        <?php endif; ?>
      </div>

      <div class="card" style="margin-top:12px">
        <h3 style="margin-top:0">Clinic Info</h3>
        <div class="clinic-info">
          <div style="font-weight:700">St. Mary Lying-In Clinic</div>
          <div>Brgy. Example, Your City</div>
          <div>☎ 0912 345 6789</div>
          <div class="small" style="margin-top:6px">Open: Mon–Sun 8:00 AM – 5:00 PM</div>
        </div>
      </div>
    </aside>
  </div>

</div>
</body>
</html>
