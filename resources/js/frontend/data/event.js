//Bar
// All Event
// export function getAllEvent(data, year = '') {
//   let dataInt = _.map(data, function(d){
//     return {
//       'omset': parseInt(d.omset),
//       'tenant': parseInt(d.tenant),
//       'pengunjung': parseInt(d.pengunjung),
//       'transaksi': parseInt(d.transaksi)
//     }
//   });

//   const maxTenant = _.maxBy(dataInt, 'tenant').tenant;
//   const maxPengunjung = _.maxBy(dataInt, 'pengunjung').pengunjung;
//   const maxTrx = _.maxBy(dataInt, 'transaksi').transaksi;
//   const m = [{'val':maxTenant},{'val':maxPengunjung},{'val':maxTrx}]
//   const maXXX = _.maxBy(m, 'val').val;

//   return {
//     legend: {
//       orient: 'horizontal',
//       left: 'center',
//       top: 'bottom',
//       formatter: function (value) {
//         value = value.toString()
//         return value.charAt(0).toUpperCase() + value.slice(1)
//       }
//     },
//     tooltip: {
//       trigger: 'axis',
//       axisPointer: {
//         type: 'shadow'
//       }
//     },
//     toolbox: {
//       show: true,
//       orient: 'vertical',
//       left: 'right',
//       top: 'top',
//       feature: {
//         saveAsImage: { show: true, title: 'Download' }
//       },
//     },
//     dataset: {
//       // dimensions: ['nama_event', 'jumlah'],
//       source: data
//     },
//     title: {
//       left: 'center',
//       // text: 'Top 5 UMKM',
//       subtext: year
//     },
//     grid: {
//       right: '20%',
//       bottom: 55
//     },
//     xAxis:
//     [
//       {
//         type: 'category',
//         // name: 'Event',
//         axisLabel: {
//           rotate: 15,
//           margin: 12
//         }
//       },
//       {
//         type: 'category',
//         // name: 'Event',
//         axisLabel: {
//           rotate: 15,
//           margin: 12
//         }
//       },
//       {
//         type: 'category',
//         // name: 'Event',
//         axisLabel: {
//           rotate: 15,
//           margin: 12
//         }
//       },
//       {
//         type: 'category',
//         // name: 'Event',
//         axisLabel: {
//           rotate: 15,
//           margin: 12
//         }
//       }
//     ],

//     yAxis: [
//       {
//         type: 'value',
//         scale: true,
//         name: 'Omset',
//         min: 0,
//         position: 'left',
//       },
//       {
//         type: 'value',
//         scale: true,
//         name: 'Tenan',
//         min: 0,
//         max: maxTenant,
//         position: 'right',
//       },
//       {
//         type: 'value',
//         scale: true,
//         name: 'Pengunjung',
//         min: 0,
//         offset: 80,
//         max: maxPengunjung,
//         position: 'right',
//       },
//       {
//         type: 'value',
//         scale: true,
//         name: 'Transaksi',
//         min: 0,
//         max: maxTrx,
//         offset: 160,
//         position: 'right',
//       }
//     ],
//     series: [
//       {
//         type: 'bar',
//         barGap: 0,
//       },
//       {
//         type: 'bar',
//         yAxisIndex: 1,
//       },
//       {
//         type: 'bar',
//         offset: 80,
//         yAxisIndex: 1,
//       },
//       {
//         type: 'bar',
//         yAxisIndex: 1,
//       },
//     ]
//   }
// }

// Indikator Event
export function getIndikatorEvent(data, year = '') {
  var labelOption = {
    normal: {
      show: false,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    legend: {
      orient: 'horizontal',
      left: 'center',
      top: 'bottom',
      formatter: function (value) {
        value = value.toString()
        return value.charAt(0).toUpperCase() + value.slice(1)
      }
    },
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
    dataset: [
      {
        // dimensions: [],
        source: data
      },
    ],
    title: {
      left: 'center',
      // text: 'Top 5 UMKM',
      subtext: year
    },
    grid: {
      bottom: 55,
      right: 85,
      left: 75
    },
    xAxis: [
      {
        type: 'category',
        // name: 'Bulan',
        axisLabel: {
          rotate: 0,
          margin: 10
        }
      },
      {
        type: 'category',
        // name: 'Bulan',
        axisLabel: {
          rotate: 0,
          margin: 10
        }
      },
    ],
    yAxis: [
      {
        type: 'value',
        scale: true,
        name: 'Transaksi',
        // max: 20000,
        min: 0,
        boundaryGap: [0.2, 0.2]
      },
      {
        type: 'value',
        scale: true,
        name: 'Omset',
        // max: 100000000,
        min: 0,
        boundaryGap: [0.2, 0.2]
      },
    ],
    series: [
    {
      type: 'bar',
      xAxisIndex: 1,
      yAxisIndex: 1,
      label: labelOption,
      // color: ['#D53A35']
    },
    {
      type: 'line',
      label: labelOption,
      // color: ['#000000']
    }
  ]
  }
}

// Top 5 Event
export function getTopEvent(data, year = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16,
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
      dimensions: ['nama_event', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      // text: 'Top 5 Event',
      subtext: year
    },
    grid: {
      bottom: 55
    },
    xAxis: {
      type: 'category',
      name: 'Nama Event',
      axisLabel: {
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Omset' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}

// Top 5 Umkm
export function getTopUmkm(data, year = '') {
  var labelOption = {
    normal: {
      show: false,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '50',
      formatter: '{@jumlah}',
      distance: '43',
      fontSize: 12,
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
      dimensions: ['nama_umkm', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      // text: 'Top 5 UMKM',
      subtext: year
    },
    grid: {
      bottom: 55
    },
    xAxis: {
      type: 'category',
      name: 'Peserta Event / UMKM',
      axisLabel: {
        rotate: 10,
        margin: 10,
        formatter: function (value) {
          value = value.toLowerCase().toString()
          return value.charAt(0).toUpperCase() + value.slice(1)
        }
      },
    },
    yAxis: { name: 'Omset' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}


// PIE
// Jenis Usaha
// -----------------------------------------------------
export function getJenisUsaha(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      formatter: '{b}: {d}%',
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    title: {
      // text: 'Jenis Usaha',
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
      // formatter: '{a} <br/>{b} : {c} ({d}%)'
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      top: 'bottom'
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
      dimensions: ['jenis_usaha', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Jenis Usaha',
        type: 'pie',
        radius: '55%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'jenis_usaha',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    ]
  }
}

// SKPD Event
// -----------------------------------------------------
export function getSkpdPembina(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      formatter: '{b}: {d}%',
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    title: {
      // text: 'SKPD Pembina',
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
      // formatter: '{a} <br/>{b} : {c} ({d}%)'
    },
    // legend: {
    //   orient: 'horizontal',
    //   left: 'center',
    //   top: 'bottom'
    // },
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
      dimensions: ['skpd', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Skpd Pembina',
        type: 'pie',
        radius: '55%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'skpd',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    ]
  }
}

// Peserta Event
// -----------------------------------------------------
export function getPesertaEvent(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      formatter: '{b}: {d}%',
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    title: {
      // text: 'Peserta Binaan',
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
      // formatter: '{a} <br/>{b} : {c} ({d}%)'
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      top: 'bottom'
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
      dimensions: ['jenis_peserta', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Peserta Binaan',
        type: 'pie',
        radius: '55%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'jenis_peserta',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    ]
  }
}


// ----------------------Indikator Keberhasilan---------------------------
// ========================================================================
// Indikator Keberhasilan
export function getIK(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    // legend: {},
    tooltip: {
      trigger: 'axis',
      axisPointer: {
        type: 'shadow'
      }
    },
    legend: {
      data: ['Omset', 'Aset', 'Tenaga Kerja'],
      orient: 'horizontal',
      left: 'center',
      top: 'bottom'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: { show: false, title: 'Download' }
      },
    },
    // dataset: {
    //   dimensions: ['indikator', 'jumlah'],
    //   source: [120, 132, 101, 134, 90, 230, 210]
    // },
    title: {
      left: 'center',
      text: 'Indikator Keberhasilan',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Bulan',
      data: [
        // 'Januari',
        // 'Februari',
        // 'Maret',
        // 'April',
        // 'Mei',
        // 'Juni',
        'Juli',
        'Agustus',
        'September',
        'Oktober',
        'November',
        'Desember'
      ],
      axisLabel: {
        rotate: 30,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: [{ name: 'Indikator' }, { name: 'Tenaga Kerja' }],
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [
      {
        name: 'Omset',
        type: 'line',
        data: [12000000, 26500000, 35700000, 41800000, 47050000, 0]
      },
      {
        name: 'Aset',
        type: 'line',
        data: [22000000, 36500000, 65700000, 61800000, 67050000, 0]
      },
      {
        name: 'Tenaga Kerja',
        type: 'line',
        data: [1020, 1580, 1233, 1976, 2079, 0]
      },
    ]
  }
}

export function getIndikatorOmset(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data.jumlah
        var rupiah = '';
        var angkarev = angka.toString().split('').reverse().join('');
        for (var i = 0; i < angkarev.length; i++) if (i % 3 == 0) rupiah += angkarev.substr(i, 3) + '.';
        return 'Rp. ' + rupiah.split('', rupiah.length - 1).reverse().join('');
      },
      distance: '43',
      fontSize: 14,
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
      dimensions: ['tahun', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      top: -10,
      // text: 'Indikator Keberhasilan - Omset',
      subtext: tahun
    },
    grid: {
      bottom: 55,
      left: 105,
      right: 55
    },
    xAxis: {
      type: 'category',
      name: 'Tahun',
      axisLabel: {
        rotate: 0,
        margin: 10
      }
    },
    yAxis: {
      name: 'Omset',
    },
    series: [{
      type: 'bar',
      // label: labelOption,
      color: ['#D53A35']
    }]
  }
}

export function getIndikatorAset(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data.jumlah
        var rupiah = '';
        var angkarev = angka.toString().split('').reverse().join('');
        for (var i = 0; i < angkarev.length; i++) if (i % 3 == 0) rupiah += angkarev.substr(i, 3) + '.';
        return 'Rp. ' + rupiah.split('', rupiah.length - 1).reverse().join('');
      },
      fontSize: 14,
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
      dimensions: ['periode', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      top: -10,
      // text: 'Indikator Keberhasilan - Aset',
      subtext: tahun
    },
    grid: {
      bottom: 55,
      left: 105,
      right: 50
    },
    xAxis: {
      type: 'category',
      name: 'Tahun',
      axisLabel: {
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Aset' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#32C5E9']
    }]
  }
}

export function getIndikatorTK(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16,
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
      dimensions: ['periode', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      top: -10,
      // text: 'Indikator Keberhasilan - Tenaga Kerja',
      subtext: tahun
    },
    grid: {
      bottom: 55,
      left: 55,
      right: 55
    },
    xAxis: {
      type: 'category',
      name: 'Tahun',
      axisLabel: {
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Tenaga Kerja' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#749F83']
    }]
  }
}


export function getIndikatorPersentase(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'inside',
      // distance: '30',
      // align: 'center',
      // verticalAlign: 'middla',
      // rotate: '90',
      formatter: '{d}%',
      // fontSize: 16,
      rich: {
        name: {
          textBorderColor: '#fff'
        }
      }
    }
  }

  return {
    title: {
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
      // formatter: '{a} <br/>{b} : {c} ({d}%)'
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      top: 'bottom'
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
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    ]
  }
}
