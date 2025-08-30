import store from '~/store'

export default async (to, from, next) => {
  const role = store.getters['auth/user'].role ? store.getters['auth/user'].role.toLowerCase() : '';
if (store.getters['auth/check'] && role !== 'lecturer' && role !== 'super admin') {
    next({ name: 'index' })
  } else {
    next()
  }
}
