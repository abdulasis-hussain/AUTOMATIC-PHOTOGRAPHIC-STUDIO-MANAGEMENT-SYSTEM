<style>
header {
  box-sizing: border-box;
  background-color: #FF8000; /* Primary orange background */
  color: #22223B; /* Dark text for contrast */
  padding: 15px 20px;
  margin-left: 250px; /* To align with the sidebar */
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: fixed;
  top: 0;
  left: 0;
  width: calc(100% - 250px);
  height: 60px;
  z-index: 1001;
  box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
  font-weight: 600;
  letter-spacing: 0.03em;
  text-transform: uppercase;
}

header h1 {
  font-size: 20px;
  color: #22223B;
  margin: 0;
  text-shadow: 1px 1px 2px #0055FF; /* Blue accent glow */
}

.user-info {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #22223B;
}

.user-info i {
  color: #0055FF; /* Complementary blue icon */
  font-size: 24px;
  transition: color 0.3s;
}

.user-info:hover i {
  color: #22223B; /* Slight invert on hover */
}

.logout-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 8px 16px;
  background-color: #22223B;
  color: #fff;
  text-decoration: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  transition: background-color 0.3s ease;
}

.logout-btn:hover {
  background-color: #0055FF;
}

.logout-btn i {
  color: #fff;
  font-size: 16px;
}

/* Responsive */
@media (max-width: 768px) {
  header {
    margin-left: 0;
    width: 100%;
    position: relative;
    padding: 10px;
  }
}
</style>

<?php
$header_client_name = isset($client_name) ? $client_name : 'Client';
?>

<header>
  <h1>Welcome, <?php echo $header_client_name; ?></h1>
  <div class="user-info" title="<?php echo $header_client_name; ?>">
    <i class="fas fa-user-circle"></i>
    <span><?php echo $header_client_name; ?></span>
    <a href="client_logout.php" class="logout-btn" title="Logout">
      <i class="fas fa-sign-out-alt"></i> Logout
    </a>
  </div>
</header>
