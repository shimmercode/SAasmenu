<template>
  <div class="auth-page">
    <div class="auth-card">
      <h1>ورود به حساب</h1>
      <p class="subtitle">به منوی دیجیتال خوش آمدید</p>
      
      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label>ایمیل</label>
          <input v-model="email" type="email" required placeholder="example@mail.com">
        </div>
        
        <div class="form-group">
          <label>رمز عبور</label>
          <input v-model="password" type="password" required placeholder="••••••••">
        </div>
        
        <div v-if="error" class="error">{{ error }}</div>
        
        <button type="submit" :disabled="loading">
          {{ loading ? 'در حال ورود...' : 'ورود' }}
        </button>
      </form>
      
      <p class="link">حساب ندارید؟ <router-link to="/register">ثبت‌نام کنید</router-link></p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const email = ref('')
const password = ref('')
const error = ref('')
const loading = ref(false)

async function handleLogin() {
  error.value = ''
  loading.value = true
  
  try {
    const response = await auth.login(email.value, password.value)
    if (response.success) {
      router.push('/dashboard')
    } else {
      error.value = response.error || 'خطا در ورود'
    }
  } catch (e: any) {
    error.value = e.response?.data?.error || 'خطا در ارتباط با سرور'
  } finally {
    loading.value = false
  }
}
</script>

<style scoped lang="scss">
.auth-page {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  padding: 20px;
}

.auth-card {
  background: white;
  padding: 40px;
  border-radius: 16px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3);
  width: 100%;
  max-width: 400px;
  
  h1 {
    font-size: 28px;
    margin-bottom: 8px;
    color: #1a1a1a;
  }
  
  .subtitle {
    color: #666;
    margin-bottom: 32px;
  }
}

.form-group {
  margin-bottom: 20px;
  
  label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: #333;
  }
  
  input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    transition: border-color 0.2s;
    
    &:focus {
      outline: none;
      border-color: #667eea;
    }
  }
}

.error {
  background: #fee;
  color: #c33;
  padding: 12px;
  border-radius: 8px;
  margin-bottom: 16px;
  font-size: 14px;
}

button {
  width: 100%;
  padding: 14px;
  background: #667eea;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: background 0.2s;
  
  &:hover:not(:disabled) {
    background: #5568d3;
  }
  
  &:disabled {
    opacity: 0.6;
    cursor: not-allowed;
  }
}

.link {
  text-align: center;
  margin-top: 20px;
  color: #666;
  
  a {
    color: #667eea;
    text-decoration: none;
    font-weight: 600;
    
    &:hover {
      text-decoration: underline;
    }
  }
}
</style>
