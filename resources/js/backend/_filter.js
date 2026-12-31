import Vue from 'vue'
import moment from 'moment'

Vue.filter('formatSize', function (size) {
  if (size > 1024 * 1024 * 1024 * 1024) {
    return (size / 1024 / 1024 / 1024 / 1024).toFixed(1) + ' TB'
  } else if (size > 1024 * 1024 * 1024) {
    return (size / 1024 / 1024 / 1024).toFixed(1) + ' GB'
  } else if (size > 1024 * 1024) {
    return (size / 1024 / 1024).toFixed(1) + ' MB'
  } else if (size > 1024) {
    return (size / 1024).toFixed(1) + ' KB'
  }
  return size.toString() + ' B'
})

Vue.filter('formatDate', function (value) {
  if (value) {
    return moment(String(value)).format('DD MMM YYYY HH:mm')
  }
});

Vue.filter('formatDateTime', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value), 'DD-MM-YYYY HH:mm').format('DD MMMM YYYY HH:mm')
  }
});

Vue.filter('formatDateShort', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value), 'DD-MM-YYYY HH:mm').format('DD MMM YYYY HH:mm')
  }
});

Vue.filter('formatDateNoTime', function (value) {
  if (value) {
    moment.locale('id')
    return moment(String(value)).format('DD MMM YYYY')
  }
});

Vue.filter('formatDateFull', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('DD MMMM YYYY')
  }
});

Vue.filter('formatDateNoYear', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('DD MMMM')
  }
});

Vue.filter('formatYearOnly', function (value) {
  if (value) {
    return moment(String(value)).format('YYYY')
  }
});

Vue.filter('formatDateOnly', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('DD')
  }
});

Vue.filter('formatMonthOnly', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('MMM')
  }
});

Vue.filter('formatDayOnly', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('ddd')
  }
});

Vue.filter('formatDayFullOnly', function (value) {
  moment.locale('id')
  if (value) {
    return moment(String(value)).format('dddd')
  }
});

Vue.filter('nullOrDash', function (value) {
  return value ? value : '-'
});

Vue.filter('formatDateFullOrDash', function (value) {
  moment.locale('id')
  return value ? moment(String(value)).format('DD MMMM YYYY') : '-'
});

Vue.filter('namaBulan', function (value) {
  const bulan = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
  ];
  return bulan[value - 1];
});
