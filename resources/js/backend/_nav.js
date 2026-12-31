import admin from './menu/admin'
import skpd from './menu/skpd'
import peserta from './menu/peserta'
import kasatpel from './menu/kasatpel'
import pendamping from './menu/pendamping'
import pimpinan from './menu/pimpinan'
import kepalaskpd from './menu/kepalaskpd'
import umum from './menu/umum'
import rekrutmen from './menu/rekrutmen'
import adminumkm from './menu/adminumkm'
import adminwilayah from './menu/adminwilayah'
import adminbankdki from './menu/adminbankdki'
import pusdiklat from './menu/pusdiklat'
import kurator from './menu/kurator'
import adminptsp from './menu/adminptsp'
import pasarjaya from './menu/pasarjaya'
import adminbpk from './menu/adminbpk'
import staffadmin from './menu/staffadmin'
import adminikm from './menu/adminikm'

function loadMenu(app) {
  let loginView = window.hasOwnProperty('loginView')
  let view = loginView ? window.loginView : 'normal'

  let menu = app.user.roles[0].menu
  if (view == 'rekrutmen')  return rekrutmen(app)
  if (menu === 'admin') return admin(app)
  if (menu === 'skpd') return skpd(app)
  if (menu === 'peserta') return peserta(app)
  if (menu === 'kasatpel') return kasatpel(app)
  if (menu === 'pendamping') return pendamping(app)
  if (menu === 'pimpinan') return pimpinan(app)
  if (menu === 'kepalaskpd') return kepalaskpd(app)
  if (menu === 'adminumkm') return adminumkm(app)
  if (menu === 'adminwilayah') return adminwilayah(app)
  if (menu === 'adminbankdki') return adminbankdki(app)
  if (menu === 'pusdiklat') return pusdiklat(app)
  if (menu === 'kurator') return kurator(app)
	if (menu === 'adminptsp') return adminptsp(app)
  if (menu === 'pasarjaya') return pasarjaya(app)
  if (menu === 'adminbpk') return adminbpk(app)
  if (menu === 'staffadmin') return staffadmin(app)
  if (menu === 'adminikm') return adminikm(app)
  //everiting else use umum
  return umum(app)
}

export default (app) => {
  return loadMenu(app)
}
