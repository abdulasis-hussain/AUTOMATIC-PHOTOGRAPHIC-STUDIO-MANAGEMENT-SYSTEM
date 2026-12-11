<!-- admin_header.php -->
<style>
header {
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
}

header h1 {
  font-weight: bold;
}

.Admin-info {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #22223B; /* Dark text for the admin info */
}

.Admin-info i {
  color: #0055FF; /* Complementary blue for the icon */
  font-size: 24px;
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
<header>
    <h1>Welcome Admin</h1>
    <div class="Admin-info">
        <i class="fas fa-user-circle"></i>
        <span>Admin Side</span>
        <a href="admin_logout.php" class="logout-btn" title="Logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</header>
