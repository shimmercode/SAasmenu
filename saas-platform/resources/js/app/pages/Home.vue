<template>
  <div class="home">
    <h1>منوی دیجیتال SaaS</h1>
    <p>پلتفرم مدیریت منوی دیجیتال</p>
    
    <div class="actions">
      <router-link to="/login" class="btn">ورود</router-link>
      <router-link to="/register" class="btn btn-primary">ثبت‌نام</router-link>
    </div>
  </div>
</template>

<style scoped>
.home {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 20px;
}

h1 {
  font-size: 48px;
  margin-bottom: 16px;
}

p {
  font-size: 20px;
  color: #666;
  margin-bottom: 40px;
}

.actions {
  display: flex;
  gap: 16px;
}

.btn {
  padding: 14px 32px;
  border-radius: 8px;
  text-decoration: none;
  font-weight: 600;
  transition: all 0.2s;
}

.btn-primary {
  background: #667eea;
  color: white;
}

.btn-primary:hover {
  background: #5568d3;
}
</style>
