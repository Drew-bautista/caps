<template>
  <div class="pending-accounts-page">
    <h1>Pending Accounts</h1>
    <div style="margin-bottom: 16px; max-width: 350px;">
      <div class="search-input-wrapper" style="position: relative; display: flex; align-items: center;">
        <input type="text" v-model="search" placeholder=" Search by name or email " style="padding-left: 32px; width: 100%; height: 32px; border-radius: 6px; border: 1px solid #cfd8dc; font-size: 1em;" />
        <svg style="position: absolute; left: 8px; width: 16px; height: 16px; color: #888; pointer-events: none;" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="9" cy="9" r="7" stroke="currentColor" stroke-width="2" />
          <line x1="14.4142" y1="14" x2="18" y2="17.5858" stroke="currentColor" stroke-width="2" stroke-linecap="round" />
        </svg>
      </div>
    </div>
    <div v-if="loading" class="pending-loading">Loading pending users...</div>
    <div v-else-if="error" class="pending-error">{{ error }}</div>
    <table v-else class="pending-table">
      <thead>
        <tr>
          <th style="text-align: left;">Name</th>
          <th style="text-align: left;">Email</th>
          <th style="text-align: left;">Date Registered</th>
          <th style="text-align: left;">Role</th>
          <th style="padding-left: 75px;">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-if="pendingUsers.length === 0">
          <td colspan="5" class="no-users">No pending accounts.</td>
        </tr>
        <tr v-for="user in filteredPendingUsers" :key="user.id">
          <td>{{ user.full_name }}</td>
          <td>{{ user.email || '-' }}</td>
          <td>{{ user.created_at ? (new Date(user.created_at)).toLocaleDateString() : '-' }}</td>
          <td><span class="role-badge" :class="user.role.toLowerCase()">{{ user.role === 'Lecturer' ? 'Admin' : user.role }}</span></td>
          <td>
  <div class="action-btn-group">
    <button class="btn btn-accept" @click="acceptUser(user.id)">Accept</button>
    <button class="btn btn-reject" @click="rejectUser(user.id)">Reject</button>
    <router-link :to="{ name: 'admin.user.view', params: { id: user.id } }" class="btn btn-view" target="_blank">View</router-link>
  </div>
</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import axios from 'axios'
import Swal from 'sweetalert2'
export default {
  name: 'PendingAccounts',
  data() {
    return {
      pendingUsers: [],
      loading: false,
      error: null,
      search: ''
    }
  },
  computed: {
    filteredPendingUsers() {
  const q = this.search.trim().toLowerCase();
  let users = this.pendingUsers;
  // Only show students if lecturer
  if (this.$store.state.auth.user && this.$store.state.auth.user.role === 'Lecturer') {
    users = users.filter(u => u.role && u.role.toLowerCase() === 'student');
  }
  if (!q) return users;
  return users.filter(u => {
    return (
      (u.full_name && u.full_name.toLowerCase().includes(q)) ||
      (u.email && u.email.toLowerCase().includes(q))
    );
  });
}
  },
  methods: {
    async fetchPendingUsers() {
      this.loading = true;
      this.error = null;
      try {
        const res = await axios.get('/api/users?status=INACTIVE');
        this.pendingUsers = Array.isArray(res.data.users)
  ? res.data.users.filter(u => u.status === 'INACTIVE')
  : [];
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to fetch pending users.';
        this.pendingUsers = [];
      } finally {
        this.loading = false;
      }
    },
   async acceptUser(id) {
  const confirmed = await Swal.fire({
    title: 'Accept this user?',
    text: 'User will be activated and allowed to login.',
    icon: 'question',
    showCancelButton: true,
    confirmButtonText: 'Accept',
    cancelButtonText: 'Cancel',
    cancelButtonColor: '#153059',
    width: '300px',
    didOpen: () => {
      const popup = Swal.getPopup();
      popup.style.transform = "scale(1.5)";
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

  if (!confirmed.isConfirmed) return;

  try {
    await axios.post(`/api/users/${id}/status`, { status: 'ACTIVE' });
    this.pendingUsers = this.pendingUsers.filter(u => u.id !== id);

    await Swal.fire({
      title: 'Accepted!',
      text: 'User has been activated.',
      icon: 'success',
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
  } catch (e) {
    await Swal.fire({
      title: 'Error',
      text: e.response?.data?.message || 'Failed to activate user.',
      icon: 'error',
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
        }
      }
    });
  }
},

async rejectUser(id) {
  const confirmed = await Swal.fire({
    title: 'Reject this user?',
    text: 'User will be suspended and cannot login.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonText: 'Reject',
    cancelButtonText: 'Cancel',
    cancelButtonColor: '#153059',
    width: '300px',
    didOpen: () => {
      const popup = Swal.getPopup();
      popup.style.transform = "scale(1.5)";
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

  if (!confirmed.isConfirmed) return;

  try {
    await axios.post(`/api/users/${id}/status`, { status: 'REJECTED' });
    this.pendingUsers = this.pendingUsers.filter(u => u.id !== id);

    await Swal.fire({
      title: 'Rejected!',
      text: 'User has been rejected.',
      icon: 'success',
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
  } catch (e) {
    await Swal.fire({
      title: 'Error',
      text: e.response?.data?.message || 'Failed to reject user.',
      icon: 'error',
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
        }
      }
    });
  }
}

  },
  mounted() {
    this.fetchPendingUsers();
  }
}
</script>

<style scoped>
.pending-accounts-page {
  background: #fff;
  border-radius: 18px;
  box-shadow: 0 4px 32px rgba(23,40,80,0.09);
  padding: 32px 36px 40px 36px;
  max-width: 900px;
  margin: 32px auto;
}
.pending-accounts-page h1 {
  font-size: 2.2rem;
  font-weight: 900;
  color: #1d3557;
  margin-bottom: 24px;
}
.pending-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: #f9fbfd;
  border-radius: 8px;
  font-size: 1.1rem;
}
.pending-table th, .pending-table td {
  padding: 13px 14px;
  text-align: left;
  vertical-align: middle;
  font-size: 1.40rem;
}
.pending-table thead th {
  font-size: 1.7rem;
  font-weight: 800;
  color: #153059;
}
.pending-table tbody tr {
  background: #fff;
  border-bottom: 1px solid #e7eef8;
  transition: background 0.2s;
}
.pending-table tbody tr:hover {
  background: #f4f8fd;
}
.action-btn-group {
  display: flex;
  gap: 8px;
  align-items: center;
}
.btn {
  font-size: 0.93rem;
  font-weight: 600;
  border-radius: 6px;
  padding: 2px 16px;
  border: none;
  cursor: pointer;
  transition: background 0.18s;
  background: #f0f4fa;
  color: #153059;
  width: auto;
  min-width: unset;
  box-sizing: border-box;
}
.btn-accept {
  background: #153059;
  color: #fff;
}
.btn-accept:hover { background: #1e396c; }
.btn-reject {
  background: #d36e7b;
  color: #fff;
}
.btn-reject:hover { background: #c0392b; }
.btn-view {
  background: #e7eef8;
  color: #153059;
}
.btn-view:hover { background: #cfd8e3; }
.no-users {
  text-align: center;
  color: #888;
  padding: 32px 0;
}
.pending-loading, .pending-error {
  text-align: center;
  padding: 32px 0;
  font-size: 1.2rem;
}
</style>
