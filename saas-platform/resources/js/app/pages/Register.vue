<template>
  <div class="auth-page">
    <div class="auth-card">
      <h1>ثبت‌نام</h1>
      <p class="subtitle">حساب جدید ایجاد کنید</p>
      
      <form @submit.prevent="handleRegister">
        <div class="form-group">
          <label>نام</label>
          <input v-model="name" type="text" required placeholder="نام شما">
        </div>
        
        <div class="form-group">
          <label>ایمیل</label>
          <input v-model="email" type="email" required placeholder="example@mail.com">
        </div>
        
        <div class="form-group">
          <label>رمز عبور</label>
          <input v-model="password" type="password" required placeholder="حداقل ۸ کاراکتر">
        </div>
        
        <div class="form-group">
          <label>تکرار رمز عبور</label>
          <input v-model="passwordConfirmation" type="password" required placeholder="تکرار رمز عبور">
        </div>
        
        <div v-if="error" class="error">{{ error }}</div>
        
        <button type="submit" :disabled="loading">
          {{ loading ? 'در حال ثبت‌نام...' : 'ثبت‌نام' }}
        </button>
      </form>
      
      <p class="link">حساب دارید؟ <router-link to="/login">وارد شوید</router-link></p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()
const auth = useAuthStore()

const name = ref('')
const email = ref('')
const password = ref('')
const passwordConfirmation = ref('')
const error = ref('')
const loading = ref(false)

async function handleRegister() {
  error.value = ''
  
  if (password.value.length < 8) {
    error.value = 'رمز عبور باید حداقل ۸ کاراکتر باشد'
    return
  }
  
  if (password.value !== passwordConfirmation.value) {
    error.value = 'تکرار رمز عبور مطابقت ندارد'
    return
  }
  
  loading.value = true
  
  try {
    const response = await auth.register({
      name: name.value,
      email: email.value,
      password: password.value,
      password_confirmation: passwordConfirmation.value,
    })
    
    if (response.success) {
      router.push('/dashboard')
    } else {
      error.value = response.error || 'خطا در ثبت‌نام'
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
  }
  
  input {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 14px;
    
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
  }
}
</style>
