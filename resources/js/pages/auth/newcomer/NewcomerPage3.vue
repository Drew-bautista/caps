<template>
  <div class="newcomer__slide-3--container">
    <div>
      <h2 class="newcomer__slide-3--heading">
        Waiting for Approval
      </h2>
      <p class="newcomer__slide-3--text mb-3">
        Thanks for submitting! Please wait for an admins to activate your account. You can sign out for now and come back later.
      </p>

      <button class="btn btn--blue btn--large mx-auto" @click="signOut">
        Sign Out
      </button>
    </div>
  </div>
</template>

<script>
import { mapGetters } from 'vuex'
import axios from 'axios'
export default {
  name: 'NewcomerPage3',

  metaInfo () { return { title: 'Newcomer - 3' } },

  computed: {
    ...mapGetters({
      user: 'auth/user',
      snackbar: 'notification/snackbar'
    })
  },

  mounted () {
    // Prevent Admin/Super Admin from seeing Student newcomer page
    if (this.user && this.user.role && this.user.role !== 'Student') {
      this.$router.replace({ name: 'explore' })
    }
  },

  methods: {
    async signOut () {
      try {
        await axios.post('/api/logout')
      } catch (e) {
        // ignore
      }
      try {
        await this.$store.dispatch('auth/logout')
      } catch (e) {}
      this.$router.replace({ name: 'login' })
    }
  }
}
</script>
