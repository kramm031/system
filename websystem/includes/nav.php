<?php
<?php
// Reusable sidebar nav: sets "active" based on the current script name
$current = basename($_SERVER['SCRIPT_NAME']);

$links = [
    ['href' => 'index.php',         'label' => 'Home'],
    ['href' => 'dashboard.php',     'label' => 'Dashboard'],
    ['href' => 'patient.php',       'label' => 'Patients'],
    ['href' => 'appointments.php',  'label' => 'Appointments'],
    ['href' => 'consultations.php', 'label' => 'Consultations'],
    ['href' => 'reports.php',       'label' => 'Reports'],
    ['href' => 'settings.php',      'label' => 'Settings'],
];
?>
<nav class="nav" aria-label="Main navigation">
  <?php foreach ($links as $ln): 
      $href = $ln['href'];
      $label = htmlspecialchars($ln['label'], ENT_QUOTES, 'UTF-8');
      $active = ($href === $current) ? ' active' : '';
  ?>
    <a href="<?php echo $href; ?>" class="<?php echo $active; ?>"><?php echo $label; ?></a>
  <?php endforeach; ?>
</nav>