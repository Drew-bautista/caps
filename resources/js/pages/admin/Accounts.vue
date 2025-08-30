<template>
  <div class="accounts-page">
    <div class="accounts-header">
      <h1>Accounts</h1>
      
      <div class="accounts-actions">

        <router-link v-if="$store.state.auth.user && $store.state.auth.user.role && $store.state.auth.user.role.toLowerCase() === 'super admin'" :to="{ name: 'admin.create' }" class="btn btn-primary">+ Create User</router-link>
        <router-link v-if="$store.state.auth.user && $store.state.auth.user.role && $store.state.auth.user.role.toLowerCase() === 'super admin'" :to="{ name: 'admin.pending-accounts' }" class="btn btn-primary" style="white-space:nowrap; padding-left: 32px; padding-right: 32px;">Pending Accounts</router-link>
        <router-link v-if="$store.state.auth.user && $store.state.auth.user.role === 'Lecturer'" :to="{ name: 'admin.pending-accounts' }" class="btn btn-primary" style="white-space:nowrap; padding-left: 32px; padding-right: 32px;">Pending Accounts</router-link>
      </div>
    </div>
    <div class="accounts-table-container">
      <div v-if="loading" class="accounts-loading">
        <div class="spinner"></div>
        <span>Loading users...</span>
      </div>
      <div v-else-if="error" class="accounts-error">
        {{ error }}
      </div>
      <table v-else class="accounts-table">
        <thead>
          <tr>
            <th>User Details</th>
            <th style="text-align: left;">
              <div class="search-input-wrapper" style="position: relative; display: flex; align-items: center;">
                <input type="text" placeholder=" Search " class="accounts-filter" v-model="searchName" style="padding-left: 32px;" />
                <svg style="position: absolute; left: 8px; width: 16px; height: 16px; color: #888; pointer-events: none;" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="9" cy="9" r="7" stroke="currentColor" stroke-width="2" />
                  <line x1="14.4142" y1="14" x2="18" y2="17.5858" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
                </svg>
              </div>
            </th>
            <th>
              <input type="text" placeholder="Status" class="accounts-filter" v-model="searchStatus" />
            </th>
            <th v-if="isSuperAdmin">Actions</th>
          </tr>
        </thead>
        <tbody>
          <tr v-if="users.length === 0 && !loading && !error">
            <td colspan="4" class="no-users">No users found.</td>
          </tr>
          <tr v-for="user in filteredUsers" :key="user.id">
            <td class="user-details">
              <div class="avatar-wrapper">
                <img v-if="user.avatar" :src="user.avatar" class="user-avatar" />
                <div v-else class="user-avatar user-avatar-fallback">
                  {{ user.name ? user.name.split(' ').map(n => n[0]).join('').toUpperCase() : '?' }}
                </div>
              </div>
              <div>
                <div class="user-name">{{ user.name }}</div>
                <div v-if="user.roleLabel" :class="['user-role',
  user.roleLabel.toLowerCase().includes('student') ? 'user-role--student' :
  user.roleLabel.toLowerCase().includes('lecturer') ? 'user-role--lecturer' :
  user.roleLabel.toLowerCase().includes('super admin') ? 'user-role--super-admin' :
  '',
  user.roleClass || roleClass(user.roleLabel)
]">
  {{ user.roleLabel === 'Lecturer' ? 'Admin' : user.roleLabel }}
</div>

              </div>
            </td>
            <td class="user-email" style="font-size: 1.50em; font-weight: 500;">{{ user.username }}</td>
            <td>
              <div v-if="isSuperAdmin || ($store.state.auth.user && $store.state.auth.user.role === 'Lecturer')">
  <select v-model="user.status" @change="setStatus(user, user.status)" class="accounts-filter">
    <option value="ACTIVE">ACTIVE</option>
    <option v-if="user.status === 'INACTIVE'" value="INACTIVE">INACTIVE</option>
    <option value="SUSPENDED">SUSPENDED</option>
    <option v-if="user.status && user.status.toUpperCase() === 'REJECTED'" value="REJECTED">REJECTED</option>
  </select>
</div>
<span v-else :class="['status-badge', statusClass(user.status)]">{{ user.status && user.status.toUpperCase() === 'REJECTED' ? 'REJECTED' : user.status }}</span>
            </td>
            <td v-if="isSuperAdmin">
  <router-link :to="`/profile/edit/page${user.id}`" class="btn btn-edit icon-btn" target="_blank" title="Edit">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
      <path stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.5a2.121 2.121 0 0 1 3 3L8 18l-4 1 1-4 11.5-11.5z"/>
    </svg>
  </router-link>
  <button class="btn btn-danger icon-btn" @click="deleteUser(user.id)" title="Delete">
    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24">
      <rect x="5" y="7" width="14" height="12" rx="2" stroke="currentColor" stroke-width="2"/>
      <path d="M3 7h18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      <path d="M10 11v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      <path d="M14 11v4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
      <path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
  </button>
</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>
import axios from 'axios'
import Swal from 'sweetalert2'
import IconEdit from '../../components/IconEdit.vue'
import IconDelete from '../../components/IconDelete.vue'
export default {
  name: 'Accounts',
  computed: {
    isSuperAdmin() {
      return this.$store.state.auth.user && this.$store.state.auth.user.role && this.$store.state.auth.user.role.toLowerCase() === 'super admin';
    },
    filteredUsers() {
  let name = this.searchName.trim().toLowerCase();
  let status = this.searchStatus.trim().toLowerCase();
  // DEBUG: log users array
  console.log('USERS DATA:', this.users);
  // Sort users: latest created_at first, fallback to id if no date
  let sorted = (this.users || []).slice().sort((a, b) => {
    const dateA = a.created_at || a.createdAt;
    const dateB = b.created_at || b.createdAt;
    if (dateA && dateB) {
      return new Date(dateB) - new Date(dateA);
    } else if (dateA) {
      return -1;
    } else if (dateB) {
      return 1;
    } else {
      // Fallback: mas mataas na id, mas bago
      return (b.id || 0) - (a.id || 0);
    }
  });

  // If the logged-in user is a Lecturer, only show Students
  if (this.$store.state.auth.user && this.$store.state.auth.user.role === 'Lecturer') {
    sorted = sorted.filter(u => u.roleLabel && u.roleLabel.toLowerCase() === 'student');
  }
  // If Super Admin, show only Student and Admin (not Super Admin)
  else if (this.$store.state.auth.user && this.$store.state.auth.user.role && this.$store.state.auth.user.role.toLowerCase() === 'super admin') {
    sorted = sorted.filter(u => {
      const role = u.roleLabel && u.roleLabel.toLowerCase();
      return role === 'student' || role === 'lecturer';
    });
  }

  return sorted.filter(u => {
    let matchSearch = !name ||
      (u.name && u.name.toLowerCase().includes(name)) ||
      (u.username && u.username.toLowerCase().includes(name)) ||
      (u.email && u.email.toLowerCase().includes(name));
    let matchStatus = !status || (u.status && u.status.toLowerCase().includes(status));
    return matchSearch && matchStatus;
  });
    }
  },
  methods: {
    roleClass(role) {
      if (!role) return '';
      if (role === 'System Administrator') return 'System Administrator';
      if (role === 'API User') return 'API User';
      if (role === 'Admin') return 'Admin';
      if (role === 'Student') return 'Student';
      if (role === 'Lecturer') return 'Lecturer';
      return '';
    },
    statusClass(status) {
      if (!status) return '';
      switch (status.toUpperCase()) {
        case 'ACTIVE': return 'active';
        case 'INACTIVE': return 'inactive';
        case 'SUSPENDED': return 'suspended';
        default: return '';
      }
    }
  },
  data() {
    return {
      users: [],
      loading: false,
      error: null,
      searchName: '',
      searchStatus: ''
    }
  },
  mounted() {
    this.fetchUsers();
  },
  methods: {
    roleClass(role) {
      if (!role) return '';
      if (role === 'System Administrator') return 'System Administrator';
      if (role === 'API User') return 'API User';
      if (role === 'Admin') return 'Admin';
      if (role === 'Student') return 'Student';
      if (role === 'Lecturer') return 'Lecturer';
      return '';
    },
    statusClass(status) {
      if (!status) return '';
      switch (status.toUpperCase()) {
        case 'ACTIVE': return 'active';
        case 'INACTIVE': return 'inactive';
        case 'SUSPENDED': return 'suspended';
        case 'REJECTED': return 'rejected';
        default: return '';
      }
    },
    async setStatus(user, status) {
      try {
        await axios.post(`/api/users/${user.id}/status`, { status });
        this.$set(user, 'status', status);
        if (this.$notify) this.$notify({ type: 'success', text: 'Status updated!' });
      } catch (e) {
        if (this.$notify) this.$notify({ type: 'error', text: e.response?.data?.message || 'Failed to update status.' });
      }
    },
    async fetchUsers() {
      this.loading = true;
      this.error = null;
      try {
        const response = await axios.get('/api/users');
        const usersArr = Array.isArray(response.data.users) ? response.data.users : [];
        this.users = usersArr.map(u => ({
          id: u.id,
          name: (u.first_name && u.last_name) ? `${u.first_name} ${u.last_name}` : (u.name || u.email || 'Unknown'),
          avatar: u.photo_url || u.avatar || '',
          username: u.username || u.email || '',
          email: u.email || '',
          roleLabel: u.role ? (u.role.charAt(0).toUpperCase() + u.role.slice(1)) : '',
          roleClass: u.role ? this.roleClass(u.role) : '',
          status: u.status ? u.status.toUpperCase() : 'INACTIVE',
        }));
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to fetch users.';
        this.users = [];
      } finally {
        this.loading = false;
      }
    },
    async setStatus(user, status) {
      try {
        await axios.post(`/api/users/${user.id}/status`, { status });
        this.$set(user, 'status', status);
        if (this.$notify) this.$notify({ type: 'success', text: 'Status updated!' });
      } catch (e) {
        if (this.$notify) this.$notify({ type: 'error', text: e.response?.data?.message || 'Failed to update status.' });
      }
    },
    async deleteUser(id) {
  const swal = this.$swal ? this.$swal : (await import('sweetalert2')).default;

  const result = await swal.fire({
    title: 'Are you sure?',
    text: 'This user will be permanently deleted!',
    icon: 'warning',
    width: '300px',
    showCancelButton: true,
    confirmButtonColor: '#d33',
    cancelButtonColor: '#153059',
    confirmButtonText: 'Yes, delete it!',
    didOpen: () => {
      const popup = swal.getPopup();
      popup.style.transform = "scale(1.3)";
      popup.style.fontSize = "1.3rem";
      popup.style.padding = "20px";

      const title = popup.querySelector('.swal2-title');
      const content = popup.querySelector('.swal2-html-container');
      const confirmBtn = popup.querySelector('.swal2-confirm');
      const cancelBtn = popup.querySelector('.swal2-cancel');

      if (title) title.style.fontSize = "2rem";
      if (content) content.style.fontSize = "1.2rem";
      if (confirmBtn) {
        confirmBtn.style.fontSize = "1.1rem";
        confirmBtn.style.padding = "5px 15px";
      }
      if (cancelBtn) {
        cancelBtn.style.fontSize = "1.1rem";
        cancelBtn.style.padding = "5px 15px";
      }
    }
  });

  if (!result.isConfirmed) return;

  try {
    await axios.delete(`/api/users/${id}`);
    this.users = this.users.filter(u => u.id !== id);

    await swal.fire({
      title: 'Deleted!',
      text: 'User has been deleted.',
      icon: 'success',
      width: '300px',
      didOpen: () => {
        const popup = swal.getPopup();
        popup.style.transform = "scale(1.3)";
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
  } catch (e) {
    await swal.fire({
      title: 'Error!',
      text: e.response?.data?.message || 'Failed to delete user.',
      icon: 'error',
      width: '300px',
      didOpen: () => {
        const popup = swal.getPopup();
        popup.style.transform = "scale(1.3)";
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
        }
      }
    });
  }
}

  }
}
</script>
      this.loading = true;
      this.error = null;
      try {
        const response = await this.$axios.get('/api/users');
        this.users = Array.isArray(response.data) ? response.data : [];
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to fetch users.';
        this.users = [];
      } finally {
        this.loading = false;
      }
    }
      this.loading = true;
      this.error = null;
      try {
        const res = await this.$axios
          ? this.$axios.get('/api/users')
          : (await import('axios')).default.get('/api/users');
        this.users = res.data;
      } catch (e) {
        this.error = 'Failed to fetch users.';
      } finally {
        this.loading = false;
      }
    }
</script>

<style scoped>
.btn.btn-primary {
  font-size: 1.35rem !important;
  font-weight: 600;
  padding: 12px 32px !important;
  border-radius: 1rem !important;
  letter-spacing: 1px;
}
.accounts-page {
  background: #fff;
  border-radius: 16px;
  box-shadow: 0 4px 32px rgba(23,40,80,0.09);
  padding: 32px 36px 40px 36px;
  max-width: 1100px;
  margin: 32px auto;
}

.accounts-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}

.accounts-header h1 {
  font-size: 2.3rem;
  font-weight: 900;
  color: #1d3557;
  margin-bottom: 0;
  letter-spacing: 2px;
}

.accounts-actions {
  display: flex;
  gap: 12px;
}

.accounts-table-container {
  overflow-x: auto;
  min-height: 120px;
}

.accounts-loading {
  display: flex;
  align-items: center;
  gap: 16px;
  justify-content: center;
  padding: 48px 0;
  color: #153059;
  font-size: 1.1em;
}

.spinner {
  width: 32px;
  height: 32px;
  border: 4px solid #e7eef8;
  border-top: 4px solid #153059;
  border-radius: 50%;
  animation: spin 1s linear infinite;
}

@keyframes spin {
  0% { transform: rotate(0deg); }
  100% { transform: rotate(360deg); }
}

.accounts-error {
  background: #ffeaea;
  color: #c0392b;
  padding: 18px;
  border-radius: 7px;
  margin: 20px 0;
  text-align: center;
  font-weight: 600;
}

.accounts-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: #f9fbfd;
  border-radius: 8px;
  font-size: 1rem;
}

.accounts-table th, .accounts-table td {
  padding: 13px 14px;
  text-align: left;
  vertical-align: middle;
}

.accounts-table thead th {
  font-size: 1.5em;
  font-weight: 700;
  color: #153059;
}

.accounts-table thead td {
  padding: 16px 10px;
  vertical-align: middle;
  font-size: 1.35em;
  color: #153059;
  border-bottom: 1px solid #f0f2f5;
}

.accounts-table tbody tr {
  background: #fff;
  border-bottom: 1px solid #e7eef8;
  transition: background 0.2s;
}

.accounts-table tbody tr:hover {
  background: #f4f8fd;
  box-shadow: 0 2px 8px rgba(23,40,80,0.05);
}

.user-details {
  display: flex;
  align-items: center;
  gap: 14px;
}

.avatar-wrapper {
  width: 44px;
  height: 44px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.user-avatar {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #153059;
  background: #e7eef8;
}

.user-avatar-fallback {
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 1.2em;
  color: #153059;
  background: #e7eef8;
  border: 2px solid #153059;
}

.no-users {
  text-align: center;
  font-size: 1.1em;
  color: #b0b0b0;
  padding: 32px 0;
  letter-spacing: 1px;
}

.user-name {
  font-size: 1.6em;
  font-weight: 700;
  font-weight: 600;
  color: #153059;
}

.user-role {
  font-size: 1.3em;
  margin-bottom: 2px;
  margin-right: 4px;
  display: inline-block;
  padding: 2px 12px;
  border-radius: 12px;
  font-weight: 700;
  background: #e7eef8;
  color: #153059;
  letter-spacing: 0.01em;
}
.user-role--student {
  background: #eafbe7;
  color: #258a1a;
  border: 1.5px solid #258a1a;
}
.user-role--lecturer {
  background: #e7f0fb;
  color: #1c4a8a;
  border: 1.5px solid #1c4a8a;
}
.user-role--super-admin {
  background: #fff4e6;
  color: #e67c00;
  border: 1.5px solid #e67c00;
}

.user-email {
  font-size: 1.2em;
  color: #6c7a92;
  font-size: 0.95em;
}

.status-badge {
  display: inline-block;
  font-weight: 700;
  padding: 4px 16px;
  border-radius: 999px;
  font-size: 0.98em;
  background: #e8f6ef;
  color: #2a9253;
  letter-spacing: 1px;
  box-shadow: 0 1px 4px rgba(23,40,80,0.03);
  border: none;
}

.status-badge.active, .status-badge.ACTIVE {
  background: #e8f6ef;
  color: #2a9253;
}

.status-badge.inactive, .status-badge.INACTIVE {
  background: #fffbe6;
  color: #b07d4e;
}

.status-badge.suspended, .status-badge.SUSPENDED {
  background: #ffeaea;
  color: #c0392b;
}
.status-badge.rejected, .status-badge.REJECTED {
  background: #f6d2e8;
  color: #c0397b;
}

.btn {
  padding: 6px 18px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  font-size: 1em;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
}

.btn-primary {
  background: #153059;
  color: #fff;
}

.btn-danger {
  background: #d36e7b;
  color: #fff;
}

.btn-success {
  background: #2a9253;
  color: #fff;
}

.btn-edit {
  background: #6c757d;
  color: #fff;
  border: none;
  padding: 0px 7px;
  font-size: 0.78em;
  border-radius: 4px;
  margin-right: 2px;
  font-weight: 600;
  transition: background 0.15s, color 0.15s;
  box-shadow: none;
  display: inline-block;
  vertical-align: middle;
}

.icon-btn {
  width: 35px;
  height: 35px;
  min-width: 35px;
  min-height: 35px;
  padding: 0;
  border-radius: 50%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1em;
  margin-right: 4px;
}

.icon-btn:last-child { margin-right: 0; }



.icon-btn:hover,
.icon-btn:focus {
  box-shadow: 0 2px 8px rgba(23,40,80,0.13);
  outline: none;
  filter: brightness(0.94);
}

.accounts-filter {
  max-width: 140px;
  width: 100%;
  min-width: 90px;
  text-align: center;
  padding: 7px 16px;
  font-size: 1.1em;
  border: 1.5px solid #dbe6f6;
  border-radius: 7px;
  padding: 7px 14px;
  font-size: 1em;
  background: #f9fbfd;
  color: #153059;
  transition: border 0.2s, box-shadow 0.2s;
  margin-bottom: 0;
  box-shadow: none;
}

.accounts-filter:focus {
  border: 1.5px solid #5bc0eb;
  outline: none;
  background: #fff;
  box-shadow: 0 2px 8px rgba(91,192,235,0.15);
}

@media (max-width: 800px) {
  .accounts-page {
    padding: 10px 2vw;
  }
  .accounts-header h1 {
    font-size: 1.3rem;
  }
  .accounts-table thead th, .accounts-table td {
    padding: 10px 4px;
    font-size: 0.95em;
  }
  .user-details { gap: 6px; }
  .avatar-wrapper, .user-avatar, .user-avatar-fallback {
    width: 36px; height: 36px; font-size: 0.95em;
  }
  .btn, .icon-btn { padding: 5px 8px; font-size: 0.95em; }
  background: #fff;
}
</style>

<style>
.icon-btn svg {
  width: 16px;
  height: 16px;
  display: block;
}
</style>

