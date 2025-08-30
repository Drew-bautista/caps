<template>
  <div class="admin-create-page">
    <h1>Create Account</h1>
    <form @submit.prevent="submitForm">
      <div class="form-group">
        <label for="name">Name</label>
        <input v-model="form.name" id="name" type="text" required />
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input v-model="form.email" id="email" type="email" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input v-model="form.password" id="password" type="password" required />
      </div>
      <div class="form-group">
        <label for="role">Role</label>
        <select v-model="form.role" id="role" required>
          <option value="Lecturer">Admin</option>
          <option value="Student">Student</option>
        </select>
      </div>
      <button type="submit" class="btn btn--blue">Create Account</button>
      <div v-if="success" class="success-message">Account created successfully!</div>
      <div v-if="error" class="error-message">{{ error }}</div>
    </form>
  </div>
</template>

<script>
import axios from 'axios'
import Swal from 'sweetalert2'
export default {
  name: 'CreateAdminAccount',
  data() {
    return {
      form: {
        name: '',
        email: '',
        password: '',
        role: 'admin',
      },
      success: false,
      error: ''
    }
  },
  methods: {
    async submitForm() {
      this.success = false
      this.error = ''
      try {
        // Adjust API endpoint as needed
        await axios.post('/api/admin/create', {
          ...this.form
        })
        this.success = true
        this.form = { name: '', email: '', password: '' }
        if (typeof Swal !== 'undefined') {
          await Swal.fire({
            title: 'Success!',
            text: 'Admin account created successfully!',
            icon: 'success',
            confirmButtonColor: '#153059',
            width: '300px',
            didOpen: () => {
              const popup = Swal.getPopup();
              popup.style.transform = "scale(1.5)";
              popup.style.fontSize = "1.3rem";
              popup.style.padding = "20px";
              const title = popup.querySelector('.swal2-title');
              const content = popup.querySelector('.swal2-html-container');
              const confirmBtn = popup.querySelector('.swal2-confirm');
              if (title) title.style.fontSize = "2rem";
              if (content) content.style.fontSize = "1.2rem";
              if (confirmBtn) {
                confirmBtn.style.fontSize = "1.1rem";
                confirmBtn.style.padding = "5px 15px";
                confirmBtn.style.backgroundColor = "#153059";
              }
            }
          });
        }
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to create admin account.'
        if (typeof Swal !== 'undefined') {
          await Swal.fire({
            title: 'Error',
            text: this.error,
            icon: 'error',
            confirmButtonColor: '#d36e7b',
            width: '300px',
            didOpen: () => {
              const popup = Swal.getPopup();
              popup.style.transform = "scale(1.5)";
              popup.style.fontSize = "1.3rem";
              popup.style.padding = "20px";
              const title = popup.querySelector('.swal2-title');
              const content = popup.querySelector('.swal2-html-container');
              const confirmBtn = popup.querySelector('.swal2-confirm');
              if (title) title.style.fontSize = "2rem";
              if (content) content.style.fontSize = "1.2rem";
              if (confirmBtn) {
                confirmBtn.style.fontSize = "1.1rem";
                confirmBtn.style.padding = "5px 15px";
                confirmBtn.style.backgroundColor = "#d36e7b";
              }
            }
          });
        }
      }
    }
  }
}
</script>

<style scoped>
.admin-create-page {
  font-size: 12px;

  max-width: 400px;
  margin: 40px auto;
  padding: 24px;
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 2px 12px rgba(0,0,0,0.06);
}
.form-group {
  margin-bottom: 18px;
}
.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  font-size: 1.15em;
}
input {
  width: 100%;
  padding: 8px;
  border: 1px solid #d3d3d3;
  border-radius: 4px;
  font-size: 1.15em;
}
button[type="submit"] {
  font-size: 1.15em;
  padding: 12px 0;
}
.success-message {
  color: #2e7d32;
  margin-top: 12px;
}
.error-message {
  color: #c62828;
  margin-top: 12px;
}
</style>
