<style>
body{
  font-family: 'Poppins', sans-serif;
}
.lawyer-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 40px;
  padding: 60px 20px;
}

.lawyer-card {
  background-color: #f6f6f6;
  border-radius: 16px;
  width: 300px;
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  align-items: center;
  transition: transform 0.3s ease;
}

.lawyer-card:hover {
  transform: translateY(-6px);
}

.lawyer-card img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.lawyer-info {
  padding: 20px;
  text-align: center;
  font-family: inherit; /* Ensures font matches your theme */
}

.lawyer-info h3 {
  margin-bottom: 5px;
  color: #27548A;
}

.lawyer-info p {
  font-size: 0.95rem;
  color: #444;
  margin: 5px 0;
}

.lawyer-btn {
  margin-top: 15px;
  background-color: #27548A;
  color: #fff;
  padding: 10px 20px;
  text-decoration: none;
  border-radius: 6px;
  font-weight: bold;
  display: inline-block;
  transition: background 0.3s ease;
}

.lawyer-btn:hover {
  background-color: #1e3d6d;
}
</style>

<div class="lawyer-grid">

  <div class="lawyer-card">
    <img src="https://i.pravatar.cc/300?img=12" alt="Lawyer Photo">
    <div class="lawyer-info">
      <h3>Sarah Malik</h3>
      <p><strong>Specialty:</strong> Family Law</p>
      <p><strong>Experience:</strong> 7 years</p>
      <p><strong>Email:</strong> sarah@example.com</p>
      <p><strong>Location:</strong> Lahore, PK</p>
      <a href="lawyer-profile.php?id=1" class="lawyer-btn">Show Profile</a>
    </div>
  </div>

  <div class="lawyer-card">
    <img src="https://i.pravatar.cc/300?img=15" alt="Lawyer Photo">
    <div class="lawyer-info">
      <h3>Hamza Qureshi</h3>
      <p><strong>Specialty:</strong> Criminal Law</p>
      <p><strong>Experience:</strong> 10 years</p>
      <p><strong>Email:</strong> hamza@example.com</p>
      <p><strong>Location:</strong> Karachi, PK</p>
      <a href="lawyer-profile.php?id=2" class="lawyer-btn">Show Profile</a>
    </div>
  </div>

  <div class="lawyer-card">
    <img src="https://i.pravatar.cc/300?img=18" alt="Lawyer Photo">
    <div class="lawyer-info">
      <h3>Amina Sheikh</h3>
      <p><strong>Specialty:</strong> Corporate Law</p>
      <p><strong>Experience:</strong> 6 years</p>
      <p><strong>Email:</strong> amina@example.com</p>
      <p><strong>Location:</strong> Islamabad, PK</p>
      <a href="lawyer-profile.php?id=3" class="lawyer-btn">Show Profile</a>
    </div>
  </div>

</div>
