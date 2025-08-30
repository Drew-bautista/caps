<template>
  <div class="admin-user-view">
    <div class="header-card" v-if="!loading && user">
      <div class="header-left">
        <div class="title-block">
          <h1 class="page-title">{{ user.first_name }} {{ user.last_name }}</h1>
          <div class="meta-row">
            <span class="badge role" :class="(user.role || '').toLowerCase()">{{ user.role === 'Lecturer' ? 'Admin' : user.role }}</span>
            <span v-if="user.tagname" class="tagname">@{{ user.tagname }}</span>
          </div>
        </div>
      </div>
      <div class="header-right">
        <router-link :to="{ name: 'admin.pending-accounts' }" class="btn btn--blue btn--compact">Back</router-link>
      </div>
    </div>

    <h1 v-else class="page-title">User Details</h1>

    <div v-if="loading" class="status">Loading user...</div>
    <div v-else-if="error" class="status error">{{ error }}</div>
    <div v-else-if="!user" class="status">No user found.</div>

    <div v-else class="card">
      <div class="section">
        <h2>Basic Info</h2>
        <div class="grid">
          <div><strong>Name:</strong> {{ user.first_name }} {{ user.last_name }}</div>
          <div><strong>Tagname:</strong> {{ user.tagname || '-' }}</div>
          <div><strong>Email:</strong> {{ user.email || '-' }}</div>
          <div><strong>Role:</strong> {{ user.role === 'Lecturer' ? 'Admin' : user.role }}</div>
        </div>
      </div>

      <div v-if="user.role === 'Student'" class="section">
        <h2>Personal Details</h2>
        <div class="grid">
          <div><strong>DOB:</strong> {{ user.dob || '-' }}</div>
          <div><strong>Gender:</strong> {{ user.gender || '-' }}</div>
          <div><strong>Mobile:</strong> {{ user.mobile || '-' }}</div>
          <div><strong>Barangay:</strong> {{ user.barangay || '-' }}</div>
          <div><strong>Street:</strong> {{ user.street || '-' }}</div>
          <div><strong>City:</strong> {{ user.city || '-' }}</div>
          <div><strong>Province:</strong> {{ user.province || '-' }}</div>
        </div>
      </div>

      <div v-if="user.role === 'Student'" class="section">
        <h2>School Information</h2>
        <div class="grid">
          <div><strong>School:</strong> {{ user.school_name || '-' }}</div>
          <div><strong>Student No.:</strong> {{ user.student_number || '-' }}</div>
          <div><strong>Year Level:</strong> {{ user.year_level || '-' }}</div>
          <div><strong>Course/Strand:</strong> {{ user.course || '-' }}</div>
          <div class="col-span-2"><strong>School Address:</strong> {{ user.school_address || '-' }}</div>
        </div>
      </div>

      <div v-if="user.role === 'Student'" class="section">
        <h2>Certificate of Enrollment / Registration Form</h2>
        <div v-if="user.certificate_url" class="file-box column">
          <div class="actions-row">
            <a :href="certificateHref" target="_blank" rel="noopener" class="btn btn--blue">Open in new tab</a>
            <a :href="certificateHref" :download="downloadFilename" class="btn btn--grey">Download</a>
          </div>
          <div v-if="isImage" class="preview">
            <img :src="certificateHref" alt="Certificate Preview" />
          </div>
          <div v-else-if="isPDF" class="preview pdf-frame">
            <iframe :src="certificateHref" title="Certificate PDF" frameborder="0"></iframe>
          </div>
          <div v-else class="muted">Unsupported preview. Use the buttons above to view/download.</div>
        </div>
        <div v-else class="muted">No certificate uploaded.</div>
      </div>

      <div v-if="user.role === 'Student'" class="section">
        <h2>Expertise & Hiring</h2>
        <div class="grid">
          <div><strong>Expertise:</strong> {{ user.expertise || '-' }}</div>
          <div><strong>Open to be hired:</strong> {{ user.is_open_hired ? 'Yes' : 'No' }}</div>
        </div>
      </div>

      <div v-if="Array.isArray(user.skills)" class="section">
        <h2>Skills</h2>
        <div class="chips">
          <span v-for="s in user.skills" :key="s.id || s.name" class="chip">{{ s.name }}</span>
        </div>
      </div>

      <div v-if="Array.isArray(user.experiences)" class="section">
        <h2>Experiences</h2>
        <div class="exp-list">
          <div v-for="(e, i) in user.experiences" :key="i" class="exp-item">
            <div class="title">{{ e.project_name }} — <span class="role">{{ e.project_role }}</span></div>
            <div class="dates">{{ fmt(e.start_date) }} - {{ fmt(e.end_date) }}</div>
          </div>
        </div>
      </div>

      
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'AdminUserView',
  data () {
    return {
      user: null,
      loading: false,
      error: null
    }
  },
  computed: {
    certificateHref () {
      if (!this.user || !this.user.certificate_url) return '#'
      // Backend stores filename in certificate_url
      return `/storage/documents/certificates/${this.user.certificate_url}`
    },
    isImage () {
      return /\.(png|jpg|jpeg)$/i.test(this.user?.certificate_url || '')
    },
    isPDF () {
      return /\.(pdf)$/i.test(this.user?.certificate_url || '')
    },
    downloadFilename () {
      return this.user?.certificate_url || 'certificate'
    },
    avatarSrc () {
      const file = this.user?.photo_url
      return file ? `/storage/images/avatar/${file}` : 'https://via.placeholder.com/80x80?text=No+Photo'
    },
    statusBadgeClass () {
      const s = (this.user?.status || '').toUpperCase()
      return {
        active: s === 'ACTIVE',
        inactive: s === 'INACTIVE',
        suspended: s === 'SUSPENDED',
        rejected: s === 'REJECTED'
      }
    }
  },
  methods: {
    async fetchUser () {
      this.loading = true
      this.error = null
      try {
        const id = this.$route.params.id
        const res = await axios.get(`/api/users/${id}`)
        this.user = res.data.user || null
      } catch (e) {
        this.error = e.response?.data?.message || 'Failed to load user.'
      } finally {
        this.loading = false
      }
    },
    fmt (d) {
      if (!d) return '-'
      const date = new Date(d)
      if (isNaN(date.getTime())) return d
      return date.toLocaleString('en-US', { year: 'numeric', month: 'long' })
    }
  },
  mounted () {
    this.fetchUser()
  }
}
  </script>

<style scoped>
.admin-user-view { max-width: 1100px; margin: 24px auto; background: #fff; border-radius: 16px; box-shadow: 0 4px 32px rgba(23,40,80,0.09); padding: 0 0 28px; font-size: 1.30rem; line-height: 1.5; }
.page-title { font-size: 2.2rem; font-weight: 800; color: #153059; margin: 0; }

.header-card { display: flex; justify-content: space-between; align-items: center; padding: 20px 28px; border-bottom: 1px solid #eef2f7; border-top-left-radius: 16px; border-top-right-radius: 16px; background: linear-gradient(180deg, #f7faff 0%, #ffffff 100%); }
.header-left { display: flex; gap: 14px; align-items: center; }
.avatar { width: 72px; height: 72px; border-radius: 50%; object-fit: cover; border: 3px solid #e6eef8; background: #fff; }
.title-block { display: flex; flex-direction: column; gap: 6px; }
.meta-row { display: flex; gap: 8px; align-items: center; }
.badge { display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; border-radius: 999px; font-weight: 800; font-size: 0.8rem; letter-spacing: .02em; }
.badge.role { background: #eef3fb; color: #153059; }
.badge.role.student { background: #e9f7ef; color: #1b5e20; }
.badge.status { background: #ede7f6; color: #4527a0; }
.badge.status.active { background: #e6f4ea; color: #1e7e34; }
.badge.status.inactive { background: #fff3e0; color: #bf360c; }
.badge.status.suspended { background: #fdecea; color: #b71c1c; }
.badge.status.rejected { background: #fce4ec; color: #880e4f; }
.tagname { color: #607d8b; font-weight: 700; }
.header-right .btn { text-decoration: none; }

.card { padding: 0 28px; }
.section { margin-top: 22px; padding-bottom: 10px; border-bottom: 1px dashed #e6eef8; }
.section h2 { font-size: 2.3rem; font-weight: 800; margin-bottom: 10px; color: #1d3557; }
.grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px 18px; }
.grid .col-span-2 { grid-column: span 2; }
.chips { display: flex; flex-wrap: wrap; gap: 6px; }
.chip { background: #eef3fb; color: #153059; border-radius: 12px; padding: 4px 10px; font-weight: 600; font-size: 2rem; }
.exp-list { display: grid; gap: 8px; }
.exp-item { background: #f7faff; border: 1px solid #e6eef8; border-radius: 8px; padding: 10px 12px; }
.exp-item .title { font-weight: 800; }
.exp-item .role { font-weight: 600; color: #3a4a6b; }
.exp-item .dates { color: #456; font-size: 2rem; }
.file-box { display: flex; align-items: flex-start; gap: 12px; }
.file-box.column { flex-direction: column; }
.actions-row { display: flex; gap: 10px; }
.preview { margin-top: 8px; }
.preview img { max-width: 520px; border: 1px solid #e6eef8; border-radius: 6px; }
.pdf-frame { width: 100%; }
.pdf-frame iframe { width: 100%; height: 520px; border: 1px solid #e6eef8; border-radius: 6px; }
.actions { margin-top: 18px; }
/* Use global button styles; only add a compact helper here */
.btn--compact { padding: 6px 12px !important; line-height: 1.1; font-size: 0.95rem; }
.status { padding: 20px 0; text-align: center; }
.error { color: #b00020; }

@media (max-width: 768px) {
  .admin-user-view { border-radius: 0; box-shadow: none; }
  .grid { grid-template-columns: 1fr; }
  .avatar { width: 56px; height: 56px; }
}

/* Force exact brand blue for this page's primary buttons */
.btn--blue { background-color: #153059 !important; border-color: #153059 !important; color: #ffffff !important; }
.btn--blue:hover, .btn--blue:focus { background-color: #102644 !important; border-color: #102644 !important; color: #ffffff !important; }
</style>
