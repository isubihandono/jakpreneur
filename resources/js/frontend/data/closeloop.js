var numeral = require('numeral');
// START GET Top SKPD

export function getTopSkpd(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'left',
      verticalAlign: 'middle',
      rotate: '30',
      color: '#000',
      paddingleft:'5',
      formatter: formatRupiah(data.jumlah),
      formatter: function convertToRupiah(item) {
        var angka = item.data.jumlah
        return formatRupiah(angka)
      },
      fontSize: 11,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    tooltip: {
      trigger: 'axis',
      axisPointer: {
        type: 'shadow'
      }
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['nama_skpd', 'jumlah'],
      source: data
    },
    grid: {
      bottom: 15,
      right: 35,
      left: 25
    },
    title: {
      left: 'center',
      // text: 'Top 5 Event',
      subtext: tahun
    },
    grid: {
      bottom: 95,
      left:95
    },
    xAxis: {
      type: 'category',
      name: 'Nama',
      axisLabel: {
        rotate: 40,
        margin: 10
      }
    },
    yAxis: { name: 'Transaksi' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}

// END GET TOP SKPD


// START GET TOTAL TRX SKPD

export function getTotalTrxSkpd(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'left',
      verticalAlign: 'middle',
      rotate: '30',
      color: '#000',
      paddingleft:'5',
      // formatter: formatRupiah(data.jumlah),
      // formatter: function convertToRupiah(item) {
      //   var angka = item.data.jumlah
      //   return formatRupiah(angka)
      // },
      fontSize: 11,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    tooltip: {
      trigger: 'axis',
      axisPointer: {
        type: 'shadow'
      }
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['nama_skpd', 'jumlah'],
      source: data
    },
    grid: {
      bottom: 15,
      right: 35,
      left: 25
    },
    title: {
      left: 'center',
      // text: 'Top 5 Event',
      subtext: tahun
    },
    grid: {
      bottom: 95,
      left:95
    },
    xAxis: {
      type: 'category',
      name: 'Nama',
      axisLabel: {
        rotate: 40,
        margin: 10
      }
    },
    yAxis: { name: 'Transaksi' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}

// END TOTAL TRX SKPD


// START GET TOP TRX GERAI

export function getTopTrxGerai(data, tahun = '') {
 var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'left',
      verticalAlign: 'middle',
      rotate: '30',
      color: '#000',
      paddingleft:'5',
      formatter: formatRupiah(data.jumlah),
      formatter: function convertToRupiah(item) {
        var angka = item.data.jumlah
        return formatRupiah(angka)
      },
      fontSize: 11,
      rich: {
        name: {
          textBorderColor: '#fff'

        }
      }
    }
  }

  return {
    tooltip: {
      trigger: 'axis',
      axisPointer: {
        type: 'shadow'
      }
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['toko', 'jumlah'],
      source: data
    },
    grid: {
      bottom: 15,
      right: 35,
      left: 25
    },
    title: {
      left: 'center',
      // text: 'Top 5 Event',
      subtext: tahun
    },
    grid: {
      bottom: 95,
      left:95
    },
    xAxis: {
      type: 'category',
      name: 'Nama',
      axisLabel: {
        rotate: 40,
        margin: 10
      }
    },
    yAxis: { name: 'Transaksi' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}

// END OF TOP TRX GERAI


// START OF TOP PRDCT
export function getTopProduct(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '30',
      align: 'left',
      verticalAlign: 'middle',
      rotate: '30',
      color: '#000',
      paddingleft:'5',
      // formatter: formatRupiah(data.jumlah),
      // formatter: function convertToRupiah(item) {
      //   var angka = item.data.jumlah
      //   return formatRupiah(angka)
      // },
      fontSize: 11,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    tooltip: {
      trigger: 'axis',
      axisPointer: {
        type: 'shadow'
      }
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['material', 'transaksi'],
      source: data
    },
    grid: {
      bottom: 15,
      right: 35,
      left: 25
    },
    title: {
      left: 'center',
      // text: 'Top 5 Event',
      subtext: tahun
    },
    grid: {
      bottom: 95,
      left:95
    },
    xAxis: {
      type: 'category',
      name: 'Nama',
      axisLabel: {
        rotate: 40,
        margin: 10
      }
    },
    yAxis: { name: 'Transaksi' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}
// END OF TOP PRDCT
function formatRupiah(data) {
  numeral.locale('id');
  return numeral(data).format('0.0a');
}
