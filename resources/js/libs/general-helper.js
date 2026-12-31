const userLoggedIn = window?.settings?.user || null
const permissions = window?.settings?.permissions || []

let user = userLoggedIn

user.can = function (permission) {
  // return false if userLoggedIn is null
  if (!userLoggedIn) return false

  // return true for super admin
  if (userLoggedIn.is_super_admin) return true

  // check user permission
  return permissions.includes(permission)
}

export default user
