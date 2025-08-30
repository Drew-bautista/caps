<template>
  <div class="manage-posts__container">
    <h1 class="manage-posts__title">Manage Posts</h1>
    <div class="manage-posts__actions">
      <div class="search-input-wrapper">
        <svg class="search-icon" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <circle cx="9" cy="9" r="7" stroke="#b0b0b0" stroke-width="2" />
          <line x1="14.4142" y1="14" x2="18" y2="17.5858" stroke="#b0b0b0" stroke-width="2" stroke-linecap="round" />
        </svg>
        <input v-model="search" class="manage-posts__search" type="text" placeholder="Search posts..." />
      </div>
      
    </div>
    <table class="manage-posts__table">
      <thead>
        <tr>
          <th class="text-right" style="width: 4%">ID</th>
          <th class="text-right" style="width: 24%">Title</th>
          <th class="text-right" style="width: 28%">Full Name</th>
          <th class="text-right" style="width: 18%">Publish Date</th>
          <th class="text-right" style="width: 26%">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="post in filteredPosts" :key="post.id">
          <td class="text-right" style="width: 4%">{{ post.id }}</td>
          <td class="text-right" style="width: 24%">{{ post.title }}</td>
          <td class="text-right" style="width: 28%">{{ post.full_name }}</td>
          <td class="text-right" style="width: 18%">{{ formatDateTime(post.publish_date) }}</td>
          <td class="text-right" style="width: 26%">
  <div class="action-btn-group d-flex justify-end">
    <button class="btn btn--xsmall btn--secondary" @click="openEditModal(post)">Edit</button>
    <button class="btn btn--xsmall btn--danger" @click="confirmDelete(post.id)">Delete</button>
    
    <a
      :href="`/@/${(post.user && post.user.tagname ? post.user.tagname : (post.full_name ? post.full_name.replace(/\s+/g, '').toLowerCase() : ''))}/message`"
      target="_blank"
      rel="noopener"
      class="btn btn--xsmall btn--primary"
    >Message</a>
  </div>
</td>
        </tr>
        <tr v-if="filteredPosts.length === 0">
          <td colspan="5" class="empty-row text-right">No posts found.</td>
        </tr>
      </tbody>
    </table>
    <!-- Pagination (optional) -->
    <div class="manage-posts__pagination" v-if="totalPages > 1">
      <button class="btn btn--small" :disabled="page === 1" @click="page--">Prev</button>
      <span>Page {{ page }} of {{ totalPages }}</span>
      <button class="btn btn--small" :disabled="page === totalPages" @click="page++">Next</button>
    </div>
    <!-- Create/Edit Modal (simplified) -->
    <modal v-if="showModal" @close="closeModal">
      <template v-slot:header>
        <h2>{{ editingPost ? 'Edit Post' : 'Create Post' }}</h2>
      </template>
      <template v-slot:body>
        <form @submit.prevent="savePost">
          <input v-model="form.title" type="text" placeholder="Title" required />
          <input v-model="form.category" type="text" placeholder="Category" required />
          <textarea v-model="form.content" placeholder="Content" required></textarea>
          <select v-model="form.status">
            <option value="draft">Draft</option>
            <option value="published">Published</option>
            <option value="archived">Archived</option>
          </select>
          <input v-model="form.publish_date" type="date" placeholder="Publish Date" />
          <input v-model="form.featured_image" type="text" placeholder="Featured Image URL" />
        </form>
      </template>
      <template v-slot:footer>
        <button class="btn btn--primary" @click="savePost">Save</button>
        <button class="btn btn--secondary" @click="closeModal">Cancel</button>
      </template>
    </modal>
  </div>
</template>

<script>
import axios from 'axios'
import store from '../../store' // Import Vuex store (fixed path)
import Swal from 'sweetalert2'
export default {
  created() {
    this.fetchPosts();
  },
  name: 'ManagePosts',
  data() {
    return {
      posts: [],
      search: '',
      page: 1,
      pageSize: 10,
      showModal: false,
      editingPost: null,
      form: {
        title: '',
        full_name: '',
        role: '',
        publish_date: '',
        content: ''
      }
    }
  },
  computed: {
    filteredPosts() {
      let filtered = this.posts.filter(post => {
        let matchesSearch = post.title.toLowerCase().includes(this.search.toLowerCase()) || (post.full_name && post.full_name.toLowerCase().includes(this.search.toLowerCase()))
        return matchesSearch
      })
      // Pagination
      const start = (this.page - 1) * this.pageSize
      return filtered.slice(start, start + this.pageSize)
    },
    totalPages() {
      let filtered = this.posts.filter(post => {
        let matchesSearch = post.title.toLowerCase().includes(this.search.toLowerCase()) || (post.full_name && post.full_name.toLowerCase().includes(this.search.toLowerCase()))
        return matchesSearch
      })
      return Math.ceil(filtered.length / this.pageSize) || 1
    }
  },
  watch: {
    selectAll(val) {
      if (val) {
        this.selected = this.filteredPosts.map(post => post.id)
      } else {
        this.selected = []
      }
    },
    page() {
      this.selectAll = false
    }
  },
  methods: {
    formatDateTime(dateStr) {
      if (!dateStr) return '';
      const d = new Date(dateStr);
      const pad = n => n < 10 ? '0' + n : n;
      const yyyy = d.getFullYear();
      const mm = pad(d.getMonth() + 1);
      const dd = pad(d.getDate());
      const hh = pad(d.getHours());
      const min = pad(d.getMinutes());
      return `${yyyy}-${mm}-${dd} ${hh}:${min}`;
    },
    async fetchPosts() {
  try {
    const response = await axios.get('/api/project/explore');
    let projects = response.data.data || response.data;
    this.posts = projects.map(project => ({
      id: project.id,
      title: project.title,
      full_name: project.user ? `${project.user.first_name} ${project.user.last_name}` : '',
      publish_date: project.created_at,
      content: project.description || '',
      project_url: project.project_url || project.url || ''
    }));
  } catch (e) {
    Swal.fire({
      icon: 'error',
      title: 'Error',
      text: 'Failed to load projects.',
      confirmButtonColor: '#153059'
    });
  }
},
    openCreateModal() {
      this.editingPost = null;
      this.form = { title: '', full_name: '', role: '', publish_date: '', content: '' };
      this.showModal = true;
    },
    openEditModal(post) {
  // Get user role from Vuex store
  const user = store.state.auth && store.state.auth.user ? store.state.auth.user : null;
  const role = user && user.role ? user.role.toLowerCase() : '';
  if (role === 'super admin') {
    // Super admin: redirect to full edit page
    if (post.project_url) {
      this.$router.push({ name: 'project.editpost', params: { id: post.project_url } });
    } else {
      alert('This project does not have a valid project URL for editing.');
    }
  } else {
    // Other users: open inline edit modal
    this.editingPost = post;
    this.form = { ...post };
    this.showModal = true;
  }
},
    closeModal() {
      this.showModal = false;
    },
    async savePost() {
      try {
        if (this.editingPost && this.editingPost.id) {
          // Update
          const response = await axios.put(`/api/posts/${this.editingPost.id}`, this.form);
          Object.assign(this.editingPost, response.data);
        } else {
          // Create
          const response = await axios.post('/api/posts', this.form);
          this.posts.push(response.data);
        }
        this.closeModal();
      } catch (e) {
        console.error(e);
      }
    },
    async confirmDelete(postId) {
      Swal.fire({
        title: 'Are you sure?',
        text: 'This action cannot be undone!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d36e7b',
        cancelButtonColor: '#153059',
        confirmButtonText: 'Yes, delete it!',
        cancelButtonText: 'Cancel',
        width: '300px',
        allowOutsideClick: false,
        allowEscapeKey: false,
        didOpen: () => {
          const popup = Swal.getPopup();
          popup.style.transform = 'scale(1.5)';
          popup.style.fontSize = '1.3rem';
          popup.style.padding = '20px';
          const title = popup.querySelector('.swal2-title');
          const content = popup.querySelector('.swal2-html-container');
          if (title) title.style.fontSize = '2rem';
          if (content) content.style.fontSize = '1.2rem';
        }
      }).then(async (result) => {
        if (result.isConfirmed) {
          try {
            await axios.delete(`/api/project/${postId}/delete`);
            this.fetchPosts();
            Swal.fire({
              icon: 'success',
              title: 'Deleted!',
              text: 'Post has been deleted.',
              confirmButtonColor: '#153059',
              width: '300px',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                const popup = Swal.getPopup();
                popup.style.transform = 'scale(1.5)';
                popup.style.fontSize = '1.3rem';
                popup.style.padding = '20px';
                const title = popup.querySelector('.swal2-title');
                const content = popup.querySelector('.swal2-html-container');
                if (title) title.style.fontSize = '2rem';
                if (content) content.style.fontSize = '1.2rem';
              }
            });
          } catch (e) {
            Swal.fire({
              icon: 'error',
              title: 'Error',
              text: e.response?.data?.message || 'Failed to delete post.',
              confirmButtonColor: '#153059',
              width: '300px',
              allowOutsideClick: false,
              allowEscapeKey: false,
              didOpen: () => {
                const popup = Swal.getPopup();
                popup.style.transform = 'scale(1.5)';
                popup.style.fontSize = '1.3rem';
                popup.style.padding = '20px';
                const title = popup.querySelector('.swal2-title');
                const content = popup.querySelector('.swal2-html-container');
                if (title) title.style.fontSize = '2rem';
                if (content) content.style.fontSize = '1.2rem';
              }
            });
          }
        }
      });
    },
    capitalize(val) {
      if (!val) return ''
      return val.charAt(0).toUpperCase() + val.slice(1)
    }
  }
}

</script>

<style scoped>
.manage-posts__container {
  padding: 2.2rem 1.2rem;
  background: #fff;
  min-height: 80vh;
  border-radius: 14px;
  box-shadow: 0 4px 24px rgba(23,40,80,0.08);
  max-width: 1100px;
  margin: 2rem auto;
}
.manage-posts__title {
  font-size: 3.3rem;
  font-weight: 900;
  color: #1d3557;
  margin-bottom: 2.90rem;
  margin-left: 2.2rem;
  letter-spacing: 2px;
}
.search-input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
  flex: 1;
  min-width: 320px;
  max-width: 100%;
  width: auto;
  margin-left: 2.2rem;
} 
.search-icon {
  position: absolute;
  left: 12px;
  width: 18px;
  height: 18px;
  pointer-events: none;
}
.manage-posts__search {
  padding-left: 38px !important;
  width: 30%;
}
.manage-posts__actions {
  display: flex;
  gap: 12px;
  margin-bottom: 20px;
  align-items: center;
  flex-wrap: wrap;
}
.manage-posts__search {
  padding: 7px 16px;
  border: 1.5px solid #dbe6f6;
  border-radius: 7px;
  font-size: 1.1em;
  background: #f9fbfd;
  color: #153059;
  transition: border 0.2s, box-shadow 0.2s;
  box-shadow: none;
}
.manage-posts__search:focus {
  border: 1.5px solid #5bc0eb;
  outline: none;
  background: #fff;
  box-shadow: 0 2px 8px rgba(91,192,235,0.15);
}
.manage-posts__table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
  box-shadow: 0 2px 12px rgba(35,41,70,0.07);
  margin-bottom: 1.5rem;
}
.manage-posts__table th, .manage-posts__table td {
  padding: 1rem 1.2rem;
  border-bottom: 1px solid #e7eef8;
  text-align: left;
  font-size: 1.40rem;
}
.manage-posts__table th {
  background: #f4f8fd;
  font-weight: 700;
  color: #153059;
  letter-spacing: 0.5px;
  font-size: 1.70rem;
}
.manage-posts__table tbody tr {
  background: #fff;
  border-bottom: 1px solid #e7eef8;
  transition: background 0.2s;
}
.manage-posts__table tbody tr:hover {
  background: #f4f8fd;
  box-shadow: 0 2px 8px rgba(23,40,80,0.05);
}
.manage-posts__table tr:last-child td {
  border-bottom: none;
}
.btn {
  padding: 6px 18px;
  border-radius: 6px;
  border: none;
  font-weight: 600;
  font-size: 1.1em;
  cursor: pointer;
  transition: background 0.2s, color 0.2s;
  margin-right: 0.2em;
  margin-bottom: 0.1em;
}
.btn:last-child {
  margin-right: 0;
}
.btn--primary {
  background: #153059;
  color: #fff;
}
.btn--primary:hover, .btn--primary:focus {
  background: #1a1f3b;
}
.btn--secondary {
  background: #b8c1ec;
  color: #232946;
}
.btn--secondary:hover, .btn--secondary:focus {
  background: #a0a9d6;
}
.btn--info {
  background: #3c91e6;
  color: #fff;
}
.btn--info:hover, .btn--info:focus {
  background: #256bb2;
}
.btn--danger {
  background: #d36e7b;
  color: #fff;
}
.btn--danger:hover, .btn--danger:focus {
  background: #c62828;
}
.btn--small {
  font-size: 0.98em;
  padding: 0.22em 0.8em;
}
.action-btn-group .btn.btn--xsmall {
  font-size: 0.92em !important;
  width: 90px !important;
  min-width: 90px !important;
  max-width: 90px !important;
  height: 32px !important;
  padding: 0 !important;
  border-radius: 5px !important;
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  text-align: center !important;
  white-space: nowrap !important;
  box-sizing: border-box !important;
}
.action-btn-group {
  display: flex;
  flex-direction: row;
  gap: 8px;
  justify-content: flex-start;
  align-items: center;
}
.action-btn-group {
  display: flex;
  flex-direction: row;
  gap: 8px;
  justify-content: flex-start;
  align-items: center;
}
.btn--secondary, .btn--info, .btn--danger, .btn--primary {
  box-shadow: 0 1px 3px rgba(35,41,70,0.06);
}
.btn:active {
  transform: scale(0.98);
}
.empty-row {
  text-align: center;
  color: #b0b0b0;
  font-style: italic;
  background: #f7f7fa;
  font-size: 1.1em;
  padding: 32px 0;
  letter-spacing: 1px;
}
.manage-posts__pagination {
  margin-top: 1.2rem;
  display: flex;
  align-items: center;
  gap: 1.1rem;
  justify-content: flex-end;
}
.manage-posts__pagination button {
  min-width: 60px;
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
.status-badge.published, .status-badge.PUBLISHED {
  background: #e8f6ef;
  color: #2a9253;
}
.status-badge.draft, .status-badge.DRAFT {
  background: #fffbe6;
  color: #b07d4e;
}
.status-badge.archived, .status-badge.ARCHIVED {
  background: #ffeaea;
  color: #c0392b;
}
@media (max-width: 800px) {
  .manage-posts__container {
    padding: 10px 2vw;
    max-width: 100vw;
    border-radius: 0;
  }
  .manage-posts__title {
    font-size: 1.3rem;
  }
  .manage-posts__table th, .manage-posts__table td {
    padding: 10px 4px;
    font-size: 0.95em;
  }
  .manage-posts__actions {
    flex-direction: column;
    align-items: stretch;
    gap: 0.7rem;
  }
}
</style>
