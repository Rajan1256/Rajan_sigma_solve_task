<template>
  <div class="d-flex align-items-center justify-content-center min-vh-100 bg-light">
    <div class="card shadow-sm border-0 rounded-4" style="width: 100%; max-width: 450px;">
      <div class="card-body p-5">
        <div class="text-center mb-4">
          <h1 class="h3 fw-bold text-dark">TaskForge</h1>
          <p class="text-muted small">Simplify your workflow with seamless task management.</p>
        </div>

        <!-- Step 1: Email Input -->
        <form v-if="step === 1" @submit.prevent="handleRequestOtp">
          <div class="mb-4">
            <label class="form-label fw-medium text-dark">Email Address</label>
            <input 
              v-model="email" 
              type="email" 
              required 
              placeholder="you@example.com"
              class="form-control form-control-lg bg-light"
            />
          </div>
          <button 
            :disabled="loading"
            class="btn btn-primary btn-lg w-100 fw-semibold rounded-3 mb-3"
          >
            <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
            {{ loading ? 'Sending...' : 'Request OTP' }}
          </button>
        </form>

        <!-- Step 2: OTP Verification -->
        <div v-else-if="step === 2">
          <div class="text-center mb-4">
            <p class="text-muted small mb-1">We've sent a 6-digit code to</p>
            <p class="fw-semibold text-dark">{{ email }}</p>
          </div>
          
          <form @submit.prevent="handleVerifyOtp">
            <div class="mb-4">
              <input 
                v-model="otp" 
                type="text" 
                maxlength="6"
                required 
                placeholder="000000"
                class="form-control form-control-lg text-center font-monospace fw-bold bg-light"
                style="letter-spacing: 0.5em; font-size: 1.5rem;"
              />
            </div>
            <button 
              :disabled="loading"
              class="btn btn-primary btn-lg w-100 fw-semibold rounded-3 mb-3"
            >
              <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ loading ? 'Verifying...' : 'Sign In' }}
            </button>
          </form>

          <div class="text-center mb-3">
            <p v-if="timer > 0" class="text-muted small mb-0">Resend code in {{ timer }}s</p>
            <button 
              v-else 
              @click="handleRequestOtp" 
              class="btn btn-link btn-sm text-decoration-none p-0"
            >
              Resend OTP
            </button>
          </div>

          <button @click="step = 1" class="btn btn-link w-100 text-muted text-decoration-none small">
            Back to email
          </button>
        </div>

        <!-- Step 3: Password Setup -->
        <div v-else-if="step === 3">
          <div class="text-center mb-4">
            <h2 class="h5 fw-bold text-dark">Set Your Password</h2>
            <p class="text-muted small">Please set a password for your account.</p>
          </div>

          <form @submit.prevent="handleSetPassword">
            <div class="mb-3">
              <label class="form-label fw-medium text-dark">New Password</label>
              <input 
                v-model="password" 
                type="password" 
                required 
                placeholder="Min 8 characters"
                class="form-control form-control-lg bg-light"
              />
            </div>
            <div class="mb-4">
              <label class="form-label fw-medium text-dark">Confirm Password</label>
              <input 
                v-model="passwordConfirmation" 
                type="password" 
                required 
                placeholder="Repeat password"
                class="form-control form-control-lg bg-light"
              />
            </div>
            <button 
              :disabled="loading"
              class="btn btn-primary btn-lg w-100 fw-semibold rounded-3 mb-3"
            >
              <span v-if="loading" class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
              {{ loading ? 'Setting Password...' : 'Complete Setup' }}
            </button>
          </form>
        </div>

        <div v-if="error" class="alert alert-danger mt-4 small mb-0 p-2 text-center" role="alert">
          {{ error }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onUnmounted } from 'vue';
import { useRouter } from 'vue-router';
import { useAuthStore } from '../stores/auth';

const router = useRouter();
const auth = useAuthStore();

const step = ref(1);
const email = ref('');
const otp = ref('');
const password = ref('');
const passwordConfirmation = ref('');
const loading = ref(false);
const error = ref('');
const timer = ref(0);
let interval = null;

const startTimer = () => {
  timer.value = 60;
  clearInterval(interval);
  interval = setInterval(() => {
    if (timer.value > 0) timer.value--;
    else clearInterval(interval);
  }, 1000);
};

onUnmounted(() => clearInterval(interval));

const handleRequestOtp = async () => {
  loading.value = true;
  error.value = '';
  try {
    await auth.requestOtp(email.value);
    step.value = 2;
    startTimer();
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to send OTP.';
  } finally {
    loading.value = false;
  }
};

const handleVerifyOtp = async () => {
  loading.value = true;
  error.value = '';
  try {
    const data = await auth.verifyOtp(email.value, otp.value);
    if (data.needs_password) {
      step.value = 3;
    } else {
      router.push({ name: 'dashboard' });
    }
  } catch (err) {
    error.value = err.response?.data?.message || 'Invalid code.';
  } finally {
    loading.value = false;
  }
};

const handleSetPassword = async () => {
  if (password.value !== passwordConfirmation.value) {
    error.value = 'Passwords do not match.';
    return;
  }

  loading.value = true;
  error.value = '';
  try {
    await auth.setPassword(password.value, passwordConfirmation.value);
    router.push({ name: 'dashboard' });
  } catch (err) {
    error.value = err.response?.data?.message || 'Failed to set password.';
    if (err.response?.data?.errors) {
        const firstError = Object.values(err.response.data.errors)[0][0];
        error.value = firstError;
    }
  } finally {
    loading.value = false;
  }
};
</script>
