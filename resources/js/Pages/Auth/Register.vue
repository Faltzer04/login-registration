<script setup>
import { reactive, ref, nextTick } from 'vue'
import { router } from '@inertiajs/vue3'

const step = ref(1)
const form = reactive({
  first_name: '',
  middle_name: '',
  surname: '',
  email: '',
  mobile_number: '',
  username: '',
  password: '',
  password_confirmation: ''
})

const errors = reactive({})
const loading = ref(false)
const showSuccessModal = ref(false)
const showToast = ref(false)
const toastMessage = ref('')

// Validation helpers
function validateStep1() {
  let valid = true
  errors.first_name = ''
  errors.surname = ''
  errors.email = ''
  errors.mobile_number = ''

  if (!form.first_name.trim()) {
    errors.first_name = 'First name is required'
    valid = false
  }
  if (!form.surname.trim()) {
    errors.surname = 'Surname is required'
    valid = false
  }
  if (!form.email.trim()) {
    errors.email = 'Email is required'
    valid = false
  } else if (!/^[^@]+@[^@]+\.[^@]+$/.test(form.email)) {
    errors.email = 'Valid email required'
    valid = false
  }
  if (!form.mobile_number.trim()) {
    errors.mobile_number = 'Mobile number is required'
    valid = false
  } else if (!/^[0-9]{10,15}$/.test(form.mobile_number)) {
    errors.mobile_number = 'Valid mobile number required'
    valid = false
  }
  return valid
}

function validateStep2() {
  let valid = true
  errors.username = ''
  errors.password = ''
  errors.password_confirmation = ''

  if (!form.username.trim()) {
    errors.username = 'Username is required'
    valid = false
  }
  if (!form.password) {
    errors.password = 'Password is required'
    valid = false
  } else if (form.password.length < 8) {
    errors.password = 'Password must be at least 8 characters'
    valid = false
  } else if (!/\d/.test(form.password)) {
    errors.password = 'Password must contain at least 1 number'
    valid = false
  }
  if (!form.password_confirmation) {
    errors.password_confirmation = 'Please confirm your password'
    valid = false
  } else if (form.password !== form.password_confirmation) {
    errors.password_confirmation = 'Passwords do not match'
    valid = false
  }
  return valid
}

const nextStep = () => {
  if (validateStep1()) {
    step.value = 2
  }
}

const submit = () => {
  if (validateStep2()) {
    loading.value = true
    // Send a plain object instead of the reactive form
    router.post('/register', { ...form }, {
      onSuccess: () => {
        showSuccessModal.value = true
      },
      onError: (serverErrors) => {
        Object.assign(errors, serverErrors)
        // Show the first error as a toast
        const firstError = Object.values(serverErrors)[0]
        toastMessage.value = Array.isArray(firstError) ? firstError[0] : firstError
        showToast.value = true
        // Auto-hide toast after 15 seconds
        nextTick(() => {
          setTimeout(() => { showToast.value = false }, 15000)
        })
      },
      onFinish: () => loading.value = false
    })
  }
}

function closeModal() {
  showSuccessModal.value = false
  router.visit('/login')
}
</script>

<template>
  <div class="container mt-5">
    <div class="card shadow p-4">
      <h3 class="mb-4">Register</h3>

      <!-- Step 1 -->
      <div v-if="step === 1">
        <div class="mb-3">
          <label>
            First Name <span class="text-danger">*</span>
          </label>
          <input v-model="form.first_name" class="form-control" />
          <div class="text-danger">{{ errors.first_name }}</div>
        </div>
        <div class="mb-3">
          <label>Middle Name</label>
          <input v-model="form.middle_name" class="form-control" />
        </div>
        <div class="mb-3">
          <label>
            Surname <span class="text-danger">*</span>
          </label>
          <input v-model="form.surname" class="form-control" />
          <div class="text-danger">{{ errors.surname }}</div>
        </div>
        <div class="mb-3">
          <label>
            Email <span class="text-danger">*</span>
          </label>
          <input v-model="form.email" type="email" class="form-control" />
          <div class="text-danger">{{ errors.email }}</div>
        </div>
        <div class="mb-3">
          <label>
            Mobile Number <span class="text-danger">*</span>
          </label>
          <input v-model="form.mobile_number" class="form-control" />
          <div class="text-danger">{{ errors.mobile_number }}</div>
        </div>
        <button @click="nextStep" class="btn btn-primary">Next</button>
      </div>

      <!-- Step 2 -->
      <div v-if="step === 2">
        <div class="mb-3">
          <label>
            Username <span class="text-danger">*</span>
          </label>
          <input v-model="form.username" class="form-control" />
          <div class="text-danger">{{ errors.username }}</div>
        </div>
        <div class="mb-3">
          <label>
            Password <span class="text-danger">*</span>
          </label>
          <input v-model="form.password" type="password" class="form-control" />
          <div class="text-danger">{{ errors.password }}</div>
        </div>
        <div class="mb-3">
          <label>
            Confirm Password <span class="text-danger">*</span>
          </label>
          <input v-model="form.password_confirmation" type="password" class="form-control" />
          <div class="text-danger">{{ errors.password_confirmation }}</div>
        </div>
        <button @click="step = 1" class="btn btn-secondary me-2">Back</button>
        <button @click="submit" :disabled="loading" class="btn btn-success">Register</button>
      </div>
    </div>

    <!-- Toast Notification -->
    <div
      v-if="showToast"
      class="toast align-items-center text-bg-danger border-0 show position-fixed top-0 end-0 m-4"
      style="z-index: 1055; min-width: 250px;"
    >
      <div class="d-flex">
        <div class="toast-body">
          {{ toastMessage }}
        </div>
        <button type="button" class="btn-close btn-close-white me-2 m-auto" @click="showToast = false"></button>
      </div>
    </div>

    <!-- Success Modal -->
    <div v-if="showSuccessModal" class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,0.5)">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Registration Successful</h5>
          </div>
          <div class="modal-body">
            <p>✅ Successfully signed up!</p>
          </div>
          <div class="modal-footer">
            <button class="btn btn-success" @click="closeModal">OK</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
