import store from '~/store'

export default async (to, from, next) => {
  // Ensure user is loaded if token exists
  if (!store.getters['auth/check'] && store.getters['auth/token']) {
    try { await store.dispatch('auth/fetchUser') } catch (e) {}
  }

  const user = store.getters['auth/user']
  const isAuthed = store.getters['auth/check']

  // Only apply to authenticated Students who are not ACTIVE
  const role = (user && user.role) ? String(user.role).toLowerCase() : ''
  const status = user && user.status

  const isStudent = role === 'student'
  const isInactive = status && status !== 'ACTIVE'

  const isNewcomerRoute = to && to.name && String(to.name).startsWith('newcomer.')
  const isLoginRoute = to && to.name === 'login'

  if (isAuthed && isStudent && isInactive) {
    // Allow only newcomer flow (1,2,3) and login page; otherwise force Page 3
    if (!isNewcomerRoute && !isLoginRoute) {
      return next({ name: 'newcomer.page3' })
    }
  }

  next()
}
