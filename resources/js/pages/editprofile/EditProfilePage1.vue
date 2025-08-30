<template>
  <div>
    <div class="form-avatar-group__container">
      <img class="edit-profile--img" :src="form.user.avatar" alt="">
      <div class=" form__file-container">
        <div>
          <label for="form2.file" class="btn btn--blue">Upload Photo</label>
          <input id="form2.file" class="form__input-file" name="form2.file" type="file" @change="uploadAvatar">
        </div>
        <button class="btn btn--grey" @click="deleteAvatar">
          Delete
        </button>
      </div>
    </div>

    <has-error :form="form2" field="file" />
    <p class="form-group__input-info mb-2">
      Max avatar size is 516KB
    </p>

    <form @submit.prevent="saveProfile" @keydown="form.onKeydown($event)">
      <div class="">
        <div class="form__input--group">
          <div class="form-group__container">
            <h4 class="form-group__input-name">
              First Name
            </h4>
            <div class="">
              <input v-model="form.user.first_name" class="form-group__input-text">
            </div>
          </div>

          <div class="form-group__container">
            <h4 class="form-group__input-name">
              Last Name
            </h4>
            <div class="">
              <input v-model="form.user.last_name" class="form-group__input-text">
            </div>
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">
            Status
          </h4>
          <div class="">
            <input v-model="form.user.role" class="form-group__input-text" disabled>
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">
            {{ form.user.role === 'Lecturer' ? 'Admin' : form.user.role }} ID Number
          </h4>
          <div class="">
            <input 
              v-model="form.user.identity_number" 
              class="form-group__input-text" 
              placeholder="e.g., 205150200111042" 
              :disabled="form.user.role === 'Lecturer'"
            >
          </div>
        </div>

        <template v-if="form.user.role !== 'Lecturer' && form.user.role !== 'Admin'">

        <!-- Personal Details -->
        <div class="form-group__container">
          <h4 class="form-group__input-name">Date of Birth</h4>
          <div class="">
            <input v-model="form.user.dob" type="date" class="form-group__input-text">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Sex / Gender</h4>
          <div class="">
            <select v-model="form.user.gender" class="form-group__input-text">
              <option value="">Select</option>
              <option value="Male">Male</option>
              <option value="Female">Female</option>
              <option value="Prefer not to say">Prefer not to say</option>
            </select>
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Mobile Number</h4>
          <div class="">
            <input v-model="form.user.mobile" type="tel" class="form-group__input-text" placeholder="e.g., 09XXXXXXXXX">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Email Address</h4>
          <div class="">
            <input v-model="form.user.email" type="email" class="form-group__input-text" placeholder="e.x., juan@example.com">
          </div>
        </div>

        <!-- Home Address -->
        <div class="form-group__container">
          <h4 class="form-group__input-name">Barangay</h4>
          <div class="">
            <input v-model="form.user.barangay" class="form-group__input-text" placeholder="e.x., San Juan">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Street / Zone</h4>
          <div class="">
            <input v-model="form.user.street" class="form-group__input-text" placeholder="e.x., Purok 3, #123 Rizal St.">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">City / Municipality</h4>
          <div class="">
            <input v-model="form.user.city" class="form-group__input-text" disabled>
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Province</h4>
          <div class="">
            <input v-model="form.user.province" class="form-group__input-text" placeholder="e.x., Nueva Ecija">
          </div>
        </div>

        <!-- School Information -->
        <div class="form-group__container">
          <h4 class="form-group__input-name">School Name</h4>
          <div class="">
            <select v-model="form.user.school_name" class="form-group__input-text" @change="onSchoolChange">
              <option value="">Select School</option>
              <option v-for="s in cabanatuanSchools" :key="s.name" :value="s.name">{{ s.name }}</option>
            </select>
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">School ID / Student Number</h4>
          <div class="">
            <input v-model="form.user.student_number" class="form-group__input-text" placeholder="e.x., 2025-12345">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Year Level / Grade</h4>
          <div class="">
            <input v-model="form.user.year_level" class="form-group__input-text" placeholder="e.x., Grade 12 / 3rd Year">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">Course / Strand (if applicable)</h4>
          <div class="">
            <input v-model="form.user.course" class="form-group__input-text" placeholder="e.x., BSIT / STEM">
          </div>
        </div>

        <div class="form-group__container">
          <h4 class="form-group__input-name">School Address</h4>
          <div class="">
            <input v-model="form.user.school_address" class="form-group__input-text" placeholder="Auto-filled when school selected">
          </div>
        </div>

        <hr class="form--hr">

  
        
        
        <div>
          <h2 class="social-media__heading">Social Media</h2>
          <div class="social-media__edit--container">
            <div class="social-media__edit-input--container">
              <span class="iconify social-media__edit--icon" data-icon="ic:baseline-facebook" />
              <input v-model="form.user.facebook" type="url" class="social-media__input" placeholder="e.x., facebook.com/john">
            </div>

            <div class="social-media__edit-input--container">
              <span class="iconify social-media__edit--icon" data-icon="mdi:gmail" />
              <input v-model="form.user.gmail" type="email" class="social-media__input" placeholder="e.x., john@gmail.com">
            </div>

            <div class="social-media__edit-input--container">
              <span class="iconify social-media__edit--icon" data-icon="mdi:instagram" />
              <input v-model="form.user.instagram" type="url" class="social-media__input" placeholder="e.x., instagram.com/john">
            </div>

            <div class="social-media__edit-input--container">
              <span class="iconify social-media__edit--icon" data-icon="mdi:twitter" />
              <input v-model="form.user.twitter" type="url" class="social-media__input" placeholder="e.x., twitter.com/john">
            </div>
          </div>
        </div>
       

        <hr class="form--hr">
        </template>

        <div class="form-group__container mb-5">
          <h4 class="form-group__input-name ">
            Tag Name
          </h4>
          <div class=" form-tag__group">
            <input id="form.user.tagname" v-model="form.user.tagname" class="form-tag__input ">
            <label for="form.user.tagname" class="form-tag"><span class="iconify" data-icon="entypo:email" /></label>
          </div>

          <has-error :form="form" field="user.tagname" />
        </div>

        
        <div class="mb-1_5 mt-5 edit-profile__buttons">
        
          <router-link
            :to="{ name: 'editprofile.page2' }"
            class="edit-profile__link btn btn--grey"
            :disabled="form.user.role === 'Lecturer'"
            :tabindex="form.user.role === 'Lecturer' ? -1 : 0"
            :style="form.user.role === 'Lecturer' ? 'pointer-events: none; opacity: 0.6;' : ''"
          >
            Next
          </router-link>
          

          <v-button :loading="form.busy" class="btn btn--blue">
            Save Changes
          </v-button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import axios from 'axios';
import Swal from 'sweetalert2'
import Form from 'vform'
import { serialize } from 'object-to-formdata'
import { mapGetters } from 'vuex'

export default {
  name: 'EditProfile1Page',

  metaInfo () { return { title: 'Edit Profile Page 1' } },

  data: () => ({
    form: new Form({
      user: {
        first_name: '',
        last_name: '',
        dob: '',
        gender: '',
        mobile: '',
        email: '',
        barangay: '',
        street: '',
        city: 'Cabanatuan City',
        province: 'Nueva Ecija',
        school_name: '',
        student_number: '',
        year_level: '',
        course: '',
        school_address: '',
        facebook: '',
        gmail: '',
        instagram: '',
        twitter: '',
        tagname: ''
      }
    }),

    form2: new Form({
      file: null
    }),

    cabanatuanSchools: [
      { name: 'Wesleyan University-Philippines (Cabanatuan)', address: 'WUP, Mabini St., Cabanatuan City' },
      { name: 'PHINMA Araullo University', address: 'Maharlika Highway, Cabanatuan City' },
      { name: 'Nueva Ecija University of Science and Technology (NEUST)', address: 'Sumacab Este, Cabanatuan City' },
      { name: 'College of the Immaculate Conception', address: 'Burgos Ave., Cabanatuan City' },
      { name: 'ABE International Business College - Cabanatuan', address: 'Maharlika Highway, Cabanatuan City' }
    ]
  }),

  computed: {
    ...mapGetters({
      data: 'auth/user',
      snackbar: 'notification/snackbar'
    }),

    firstName () {
      return this.data.first_name.toLowerCase()
    }
  },

  mounted: function () {
    this.getUser();
    // Auto-generate Admin ID for Lecturer/Admin if not set
    if ((this.form.user.role === 'Lecturer' || this.form.user.role === 'Admin') && !this.form.user.identity_number) {
      // Generate a short random 3-digit number
      const randomDigits = Math.floor(100 + Math.random() * 900);
      this.form.user.identity_number = 'ADM' + randomDigits;
    }
  },

  created() {
    this.getUser();
  },
  methods: {
    async getUser() {
      console.log('getUser called');
  console.log('userId:', this.$route.params.id);
      const userId = this.$route.params.id;
      if (userId) {
        try {
          this.form.busy = true;
          const res = await axios.get(`/api/users/${userId}`)
          console.log(res.data);
          this.$set(this.form, 'user', res.data.user);
        } catch (e) {
          this.snackbar.open('Failed to load user data');
          console.error('API error:', e);
        } finally {
          this.form.busy = false;
        }
      } else {
        this.form.user = this.data;
      }
    },

    onSchoolChange () {
      const sel = this.cabanatuanSchools.find(s => s.name === this.form.user.school_name)
      if (sel) this.form.user.school_address = sel.address
    },

    async uploadAvatar (e) {
      const file = e.target.files[0]
      // Do some client side validation...
      this.form2.file = file
      const userId = this.form.user.id || this.$route.params.id;
      this.form2.submit('post', `/api/user/avatar/${userId}`, {
        transformRequest: [function (data, headers) {
          return serialize(data)
        }]
      })
        .then(({ data }) => {
          // Only update Vuex/auth if editing own profile
          const editingOwnProfile = !this.$route.params.id || String(this.data.id) === String(this.form.user.id);
          if (editingOwnProfile) {
            this.$store.dispatch('auth/updateAvatar', {
              avatar: data.avatar
            });
          } else {
            // Update only the form's user avatar for preview
            this.form.user.avatar = data.avatar;
            this.form.user.photo_url = data.avatar;
          }
          this.snackbar.open(data.message);
        })
        .catch(e => {
          this.snackbar.open(e.response.data.message)
        })
    },

    async deleteAvatar (e) {
      this.form.submit('delete', '/api/user/avatar')
        .then(({ data }) => {
          this.$store.dispatch('auth/updateAvatar', {
            avatar: data.avatar
          })

          this.snackbar.open(data.message)
        })
    },

    async saveProfile(e) {
      const userId = this.form.user.id || this.$route.params.id;
      // Ensure last_name is not null
      if (!this.form.user.last_name) this.form.user.last_name = '';
      this.form.busy = true;
      try {
        const res = await this.form.post(`/api/user/saveprofile/${userId}`);
        // Only update Vuex store if editing self
        if (userId == this.data.id) {
          this.$store.dispatch('auth/updateUser', {
            user: res.data.user
          });
        }
        if (typeof Swal !== 'undefined') {
          await Swal.fire({
            title: 'Success!',
            text: res.data.message || 'Profile updated!',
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
        let msg = 'Failed to save profile';
        if (e.response && e.response.data && e.response.data.message) {
          msg = e.response.data.message;
        }
        if (typeof Swal !== 'undefined') {
          await Swal.fire({
            title: 'Error',
            text: msg,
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
        console.error('Save error:', e.response ? e.response.data : e);
      } finally {
        this.form.busy = false;
      }
    }
  }

}
</script>
