<template>
  <div class="settings__container">
    <TopImage :type="1" />

    <div class="settings-form--container">
      <form @submit.prevent="update" @keydown="form.onKeydown($event)">
        <!-- Password -->
        <h2 class="settings__h3">
          Change Password
        </h2>

        <div class="login-input--container">
          <input v-model="form.password" class="login-input" placeholder="New Password" type="password" required>
          <has-error :form="form" field="password" />
        </div>

        <div class="login-input--container">
          <input v-model="form.password_confirmation" class="login-input" placeholder="Re-Type New Password" type="password" required>
          <has-error :form="form" field="password_confirmation" />
        </div>

        <v-button :loading="form.busy" class="btn btn--blue ml-auto">
          Save Changes
        </v-button>
      </form>
    </div>
  </div>
</template>

<script>
import Form from 'vform'
import { mapGetters } from 'vuex'

export default {
  name: 'SettingsPage',

  middleware: ['auth'],

  metaInfo () { return { title: 'Settings' } },

  data: () => ({
    form: new Form({
      password: '',
      password_confirmation: ''
    })
  }),

  computed: {
    ...mapGetters({
      snackbar: 'notification/snackbar'
    })
  },

  methods: {
    async update () {
      const Swal = (await import('sweetalert2')).default;
      Swal.fire({
        title: 'Are you sure?',
        text: 'Do you want to change your password?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d36e7b',
        cancelButtonColor: '#153059',
        confirmButtonText: 'Yes, change',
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
          this.form.patch('/api/settings/password')
            .then(response => {
              Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Password has been changed.',
                confirmButtonColor: '#2046A9',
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
              }).then(() => {
                this.form.password = '';
                this.form.password_confirmation = '';
              });
            })
            .catch(e => {
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: e.response?.data?.message || 'Failed to change password.',
                confirmButtonColor: '#2046A9',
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
            });
        }
      });
    }
  }
}
</script>
