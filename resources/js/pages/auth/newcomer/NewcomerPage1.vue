<template>
  <div>
    <h2 class="newcomer__h2 mb-3">
      Personal Information
    </h2>
    <div class="form-avatar-group__container">
      <img class="edit-profile--img" :src="data.avatar" alt="">
      <div class=" form__file-container">
        <div>
          <label for="form2.file" class="btn btn--blue newcomer__btn--upload">
            <span>Upload</span>
            <!-- <span v-if="$matchMedia.xl">New</span> -->
            <span>Photo</span>
          </label>
          <input id="form2.file" class="form__input-file" name="form2.file" type="file" @change="uploadAvatar">
        </div>
        <button class="btn btn--grey newcomer__btn--delete" @click="deleteAvatar">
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

        <div class="form-group__container">
          <h4 class="form-group__input-name">
            Status
          </h4>
          <div class="">
            <input :value="form.user.role === 'Lecturer' ? 'Admin' : form.user.role" class="form-group__input-text" disabled>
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

        <!-- Proof of Student Status -->
        <div class="form-group__container">
          <h4 class="form-group__input-name">Certificate of Enrollment / Registration Form</h4>
          <div class="form__file-container">
            <label for="formCertificate.file" class="btn btn--blue newcomer__btn--upload">
              <span>Upload</span>
              <span>Certificate</span>
            </label>
            <input id="formCertificate.file" class="form__input-file" name="formCertificate.file" type="file" @change="uploadCertificate">
          </div>
          <has-error :form="formCertificate" field="certificate" />
          <p class="form-group__input-info mb-2">Accepted: PDF/JPEG/PNG • Max 2MB</p>
        </div>

        <hr class="form--hr">

        
          <h2 class="social-media__heading">
            Social Media
          </h2>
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
        <div class="">
          <button class="btn btn--blue btn--desktop ml-auto" @click="saveProfile">
            Next
          </button>
        </div>
      </div>
    </form>
  </div>
</template>

<script>
import Form from 'vform'
import { serialize } from 'object-to-formdata'
import { mapGetters } from 'vuex'
// import snarkdown from 'snarkdown'

export default {
  name: 'NewcomerPage1',

  metaInfo () { return { title: 'Newcomer - 1' } },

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
        tagname: ''
      }
    }),

    form2: new Form({
      file: null
    }),

    formCertificate: new Form({
      certificate: null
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
    this.getUser()
    // If already finished Page 1, push forward to Page 2 (forward-only flow)
    const u = this.data
    const page1Done = !!(u && u.tagname) && !!(u.school_name || u.student_number || u.course)
    if (u && u.role === 'Student' && u.status && u.status !== 'ACTIVE' && page1Done) {
      this.$router.replace({ name: 'newcomer.page2' })
      return
    }
  },

  methods: {
    async getUser () {
      this.form.user = this.data
    },

    onSchoolChange () {
      const sel = this.cabanatuanSchools.find(s => s.name === this.form.user.school_name)
      if (sel) this.form.user.school_address = sel.address
    },

    async uploadAvatar (e) {
      const file = e.target.files[0]

      // Do some client side validation...

      this.form2.file = file

      this.form2.submit('post', '/api/user/avatar', {
        transformRequest: [function (data, headers) {
          return serialize(data)
        }]
      })
        .then(({ data }) => {
          this.$store.dispatch('auth/updateAvatar', {
            avatar: data.avatar
          })

          this.snackbar.open(data.message)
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

    async uploadCertificate (e) {
      const file = e.target.files[0]
      this.formCertificate.certificate = file
      this.formCertificate.submit('post', '/api/user/certificate', {
        transformRequest: [function (data, headers) {
          return serialize(data)
        }]
      }).then(({ data }) => {
        this.snackbar.open(data.message || 'Certificate uploaded successfully')
      })
    },

    async saveProfile () {
      this.form.post('/api/user/saveprofile/1')
        .then(({ data }) => {
          this.$store.dispatch('auth/updateUser', {
            user: data.user
          })
          this.$router.push({ name: 'newcomer.page2' })
        })
    }
  }

}
</script>
