var numeral = require('numeral');

// tahun
export function getTahun(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahun', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Tiap Tahun',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahun',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#43a047']
    }]
  }
}

export function getTahapan(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Tiap Tahapan PKT',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getTahapanV2(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Tiap Tahapan PKT',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getTahapanV3(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Tiap Tahapan',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption, color: ['#ff8264'] }]
  }
}

export function getRealisasi(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Realisasi',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getRealisasiV2(data,tahun='') {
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
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta Realisasi',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 55,
        margin: 10
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption, color: ['#ff8264'] }]
  }
}

export function getSkpd(data, tahun='') {
  var labelOption = {
    normal: {
      show: true,
      position: 'right',
      // distance: '-30',
      // color: '#eee',
      // align: 'middle',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16,
    }
  }

  return {
    // legend: {},
    tooltip: {},
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['skpd', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      text: 'Jumlah Peserta tiap SKPD',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      left: 325,
      top: 50,
      bottom: 30,
    },
    yAxis: {
      type: 'category',
      name: 'SKPD',
      axisLabel: {
        interval: 0,
        fontSize: 10,
        margin: 5
      }
    },
    xAxis: {},
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{
      type: 'bar',
      label: labelOption,
      encode: {
        x: 'jumlah',
        y: 'skpd'
      }
    }]
  }
}

export function getKelompokSasaran(data, tahun='') {
  var labelOption = {
    normal: {
      show: true,
      // position: 'top',
      // distance: '20',
      // align: 'center',
      // verticalAlign: 'middla',
      // rotate: '90',
      formatter: '{b}: {d}%',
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
      text: 'Harapan Bergabung',
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return item.seriesName+' <br/>'+item.name+': '+item.value.jumlah+' ('+item.percent+'%)'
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
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['kelompok_sasaran', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Kelompok Sasaran',
        type: 'pie',
        radius: '55%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'kelompok_sasaran',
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

export function getGender(data, tahun='') {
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
      text: 'Jenis Kelamin',
      subtext: tahun,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return item.seriesName+' <br/>'+item.name+': '+item.value.jumlah+' ('+item.percent+'%)'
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
        saveAsImage: {show: true, title: 'Download'}
      },
    },
    dataset: {
      dimensions: ['gender', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Jenis Kelamin',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'gender',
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

export function getProfUsaha(data) {
  // console.log(data);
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
  // var colorPalette = ['#f5d20a', '#f50a0a', '#040bfb']

  return {
    title: {
      // text: '',
      // subtext: 'Total Peserta : 200 Orang',
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return item.seriesName+' <br/>'+item.name+': '+item.value.jumlah+' ('+item.percent+'%)'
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
      dimensions: ['profUsaha', 'jumlah'],
      source: data
    },
    series: [
      {
        name: '',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'profUsaha',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        },
      }
    ]
  }
}


export function getProfKurasi(data) {
  // console.log(data);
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
  // var colorPalette = ['#f5d20a', '#f50a0a', '#040bfb']

  return {
    title: {
      // text: '',
      // subtext: 'Total Peserta : 200 Orang',
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return item.seriesName+' <br/>'+item.name+': '+item.value.jumlah+' ('+item.percent+'%)'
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
      dimensions: ['profKurasi', 'jumlah'],
      source: data
    },
    series: [
      {
        name: '',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'profKurasi',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        },
      }
    ]
  }
}


export function getPesertaProfilKurasi(data) {
  // console.log(data);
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
  // var colorPalette = ['#f5d20a', '#f50a0a', '#040bfb']

  return {
    title: {
      // text: '',
      // subtext: 'Total Peserta : 200 Orang',
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return item.seriesName+' <br/>'+item.name+': '+item.value.jumlah+' ('+item.percent+'%)'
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
      dimensions: ['range_usia', 'jumlah'],
      source: data
    },
    series: [
      {
        name: '',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'range_usia',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        },
      }
    ]
  }
}

export function getJenisUsaha(data) {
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
      text: 'Jenis Usaha',
      // subtext: tahun,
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

export function getWilayah(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '90',
      formatter: '{@jumlah}',
      fontSize: 10,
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
      dimensions: ['kecamatan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
    },
    grid: {
      bottom: 100
    },
    xAxis: {
      type: 'category',
      name: 'Kecamatan',
      axisLabel: {
        fontSize: 9,
        rotate: 55,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}


export function getWilayahKurasi(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '90',
      formatter: '{@jumlah}',
      fontSize: 10,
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
      dimensions: ['wilayahKurasi', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
    },
    grid: {
      bottom: 100
    },
    xAxis: {
      type: 'category',
      name: 'wilayahKurasi',
      axisLabel: {
        fontSize: 9,
        rotate: 55,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}


export function getBrandingKurasi(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '90',
      formatter: '{@jumlah}',
      fontSize: 10,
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
      dimensions: ['branding', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
    },
    grid: {
      bottom: 100
    },
    xAxis: {
      type: 'category',
      name: 'branding',
      axisLabel: {
        fontSize: 9,
        rotate: 55,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}



export function getOmset(tahun,data) {
  var labelOption = {
    normal: {
      show: true,
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data
        return formatRupiah(angka)
      },
    }
  }

  var series = []
  series = data.map(function (data) {
    return {
      type: 'line',
      name: [...new Set(data.map(v => v.tahun))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      symbol: 'emptyCircle',
      symbolSize: 4,
      showSymbol: true,
      showAllSymbol: 'auto',
      legendHoverLink: true,
      clip: true,
      lineStyle: {
        width: 2,
        type: 'solid',
      },
      emphasis: {
        scale: true,
        lineStyle: {
          width: 'bolder'
        }
      },
    }
  });

  var legend = []
  legend = data.map(function (data) {
    return [...new Set(data.map(v => v.tahun))].pop()
  });

  return {
    // title: {
    //   left: 'center',
    //   text: 'Jumlah Omset',
    //   subtext: tahun ? 'Tahun ' + tahun : null,
    //   textStyle: {
    //     fontFamily: 'Poppins',
    //     fontSize: 14
    //   }
    // },
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function(jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + numeral(v.data).format('$0,0') +'<br/>') + '</div>'
        var string = text.toString().split(",").join("")
        return string
      },
      displayMode: "single",
      backgroundColor: '#fff',
      borderColor: 'rgb(255, 70, 131)',
      padding: null,
      borderWidth: 1,
      padding: 5,
      borderRadius: 4,
      textStyle: {
        color: '#666',
        fontSize: 12
      },
      axisPointer: {
        type: 'line',
        axis: 'auto',
        crossStyle: {
          color: '#999',
          width: 1,
          type: 'dashed'
        }
      }
    },
    legend: {
      data: legend,
      top: 'auto'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
    },
    grid: {
      show: false,
      left: '3%',
      right: '4%',
      bottom: '3%',
      containLabel: true,
      backgroundColor: 'rgba(255, 255, 255, 1)'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.bulan),
      boundaryGap: false,
      axisLine: {
        lineStyle: {
          color: '#727B84'
        }
      },
      axisLabel: {
        color: '#727B84',
      },
      offset: 5
    },
    yAxis: {
      show: true,
      offset: 5,
      type: 'value',
      axisLine: {
        show: false,
        symbol: 'none'
      },
      axisTick: {
        show: false,
      },
      axisLabel: {
        color: '#727B84',
        formatter: function convertToRupiah(jumlah) {
          return formatRupiah(jumlah)
        },
      }
    },
    series: series,
    axisPointer: [{
      show: 'auto',
      type: 'line',
      lineStyle: {
        color: '#999',
        width: 1,
        type: 'dashed'
      }
    }]
  }
}

export function getQris(tahun,data) {
  var labelOption = {
    normal: {
      show: true,
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data
        return formatRupiah(angka)
      },
    }
  }

  var series = []
  series = data.map(function (data) {
    return {
      type: 'line',
      name: [...new Set(data.map(v => v.tahun))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      symbol: 'emptyCircle',
      symbolSize: 4,
      showSymbol: true,
      showAllSymbol: 'auto',
      legendHoverLink: true,
      clip: true,
      lineStyle: {
        width: 2,
        type: 'solid',
      },
      emphasis: {
        scale: true,
        lineStyle: {
          width: 'bolder'
        }
      },
    }
  });

  var legend = []
  legend = data.map(function (data) {
    return [...new Set(data.map(v => v.tahun))].pop()
  });

  return {
    // title: {
    //   left: 'center',
    //   text: 'Jumlah Omset',
    //   subtext: tahun ? 'Tahun ' + tahun : null,
    //   textStyle: {
    //     fontFamily: 'Poppins',
    //     fontSize: 14
    //   }
    // },
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function(jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + numeral(v.data).format('$0,0') +'<br/>') + '</div>'
        var string = text.toString().split(",").join("")
        return string
      },
      displayMode: "single",
      backgroundColor: '#D80032',
      borderColor: 'rgb(255, 0, 0)',
      padding: null,
      borderWidth: 1,
      padding: 5,
      borderRadius: 4,
      textStyle: {
        color: '#EEEDED',
        fontSize: 12
      },
      axisPointer: {
        type: 'line',
        axis: 'auto',
        crossStyle: {
          color: '#999',
          width: 1,
          type: 'dashed'
        }
      }
    },
    legend: {
      data: legend,
      top: 'auto'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
    },
    grid: {
      show: false,
      left: '3%',
      right: '4%',
      bottom: '3%',
      containLabel: true,
      backgroundColor: 'rgba(255, 255, 255, 1)'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.bulan),
      boundaryGap: false,
      axisLine: {
        lineStyle: {
          color: '#D80032'
        }
      },
      axisLabel: {
        color: '#D80032',
      },
      offset: 5
    },
    yAxis: {
      show: true,
      offset: 5,
      type: 'value',
      axisLine: {
        show: false,
        symbol: 'none'
      },
      axisTick: {
        show: false,
      },
      axisLabel: {
        color: '#D80032',
        formatter: function convertToRupiah(jumlah) {
          return formatRupiah(jumlah)
        },
      }
    },
    series: series,
    axisPointer: [{
      show: 'auto',
      type: 'line',
      lineStyle: {
        color: '#999',
        width: 1,
        type: 'dashed'
      }
    }]
  }
}

export function getAset(tahun, data) {
  var labelOption = {
    normal: {
      show: true,
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data
        return formatRupiah(angka)
      },
    }
  }

  var series = []
  series = data.map(function (data) {
    return {
      type: 'line',
      stack: 'aset',
      name: [...new Set(data.map(v => v.tahun))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      symbol: 'emptyCircle',
      symbolSize: 4,
      showSymbol: true,
      showAllSymbol: 'auto',
      legendHoverLink: true,
      clip: true,
      lineStyle: {
        width: 2,
        type: 'solid',
      },
      emphasis: {
        scale: true,
        lineStyle: {
          width: 'bolder'
        }
      },
    }
  });

  var legend = []
  legend = data.map(function (data) {
    return [...new Set(data.map(v => v.tahun))].pop()
  });

  return {
    // title: {
    //   left: 'center',
    //   text: 'Jumlah Aset',
    //   subtext: tahun ? 'Tahun ' + tahun : null,
    //   textStyle: {
    //     fontFamily: 'Poppins',
    //     fontSize: 14
    //   }
    // },
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function (jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + numeral(v.data).format('$0,0') + '<br/>') + '</div>'
        var string = text.toString().split(",").join("")
        return string
      },
      backgroundColor: '#fff',
      borderColor: 'rgb(255, 70, 131)',
      padding: null,
      borderWidth: 1,
      padding: 5,
      borderRadius: 4,
      textStyle: {
        color: '#666',
        fontSize: 12
      },
      axisPointer: {
        type: 'line',
        axis: 'auto',
        crossStyle: {
          color: '#999',
          width: 1,
          type: 'dashed'
        }
      }
    },
    legend: {
      data: legend,
      top: 'auto'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
    },
    grid: {
      show: false,
      left: '3%',
      right: '4%',
      bottom: '3%',
      containLabel: true,
      backgroundColor: 'rgba(255, 255, 255, 1)'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.periode),
      boundaryGap: false,
      axisLine: {
        lineStyle: {
          color: '#727B84'
        }
      },
      axisLabel: {
        color: '#727B84',
      },
      offset: 5
    },
    yAxis: {
      show: true,
      offset: 5,
      type: 'value',
      splitNumber: 5,
      axisLine: {
        show: false,
        symbol: 'none'
      },
      axisTick: {
        show: false,
      },
      axisLabel: {
        color: '#727B84',
        formatter: function convertToRupiah(jumlah) {
          return formatRupiah(jumlah)
        },
      }
    },
    series: series,
    axisPointer: [{
      show: 'auto',
      type: 'line',
      lineStyle: {
        color: '#999',
        width: 1,
        type: 'dashed'
      }
    }]
  }
}

export function getTenagaKerja(tahun, data) {
  var labelOption = {
    normal: {
      show: true,
      formatter: '{c} Orang',
    }
  }

  var series = []
  series = data.map(function (data) {
    return {
      type: 'line',
      stack: 'tk',
      name: [...new Set(data.map(v => v.tahun))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      symbol: 'emptyCircle',
      symbolSize: 4,
      showSymbol: true,
      showAllSymbol: 'auto',
      legendHoverLink: true,
      clip: true,
      lineStyle: {
        width: 2,
        type: 'solid',
      },
      emphasis: {
        scale: true,
        lineStyle: {
          width: 'bolder'
        }
      },
    }
  });

  var legend = []
  legend = data.map(function (data) {
    return [...new Set(data.map(v => v.tahun))].pop()
  });

  return {
    // title: {
    //   left: 'center',
    //   text: 'Jumlah Tenaga Kerja',
    //   subtext: tahun ? 'Tahun ' + tahun : null,
    //   textStyle: {
    //     fontFamily: 'Poppins',
    //     fontSize: 14
    //   }
    // },
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function (jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + v.data + ' Orang<br/>') + '</div>'
        var string = text.toString().split(",").join("")
        return string
      },
      backgroundColor: '#fff',
      borderColor: 'rgb(255, 70, 131)',
      padding: null,
      borderWidth: 1,
      padding: 5,
      borderRadius: 4,
      textStyle: {
        color: '#666',
        fontSize: 12
      },
      axisPointer: {
        type: 'line',
        axis: 'auto',
        crossStyle: {
          color: '#999',
          width: 1,
          type: 'dashed'
        }
      }
    },
    legend: {
      data: legend,
      top: 'auto'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
    },
    grid: {
      show: false,
      left: '3%',
      right: '4%',
      bottom: '3%',
      containLabel: true,
      backgroundColor: 'rgba(255, 255, 255, 1)'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.periode),
      boundaryGap: false,
      axisLine: {
        lineStyle: {
          color: '#727B84'
        }
      },
      axisLabel: {
        color: '#727B84',
      },
      offset: 5
    },
    yAxis: {
      show: true,
      offset: 5,
      type: 'value',
      axisLine: {
        show: false,
        symbol: 'none'
      },
      axisTick: {
        show: false,
      },
      axisLabel: {
        color: '#727B84',
        formatter: '{value} Orang',
      }
    },
    series: series,
    axisPointer: [{
      show: 'auto',
      type: 'line',
      lineStyle: {
        color: '#999',
        width: 1,
        type: 'dashed'
      }
    }]
  }
}

export function getTahunBergabung(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
    },
    legend: {
      orient: "horizontal",
      left: "center",
      bottom: "bottom",
    },
    dataset: {
      dimensions: ['periode', 'jumlah'],
      source: data
    },
    series: [{
      name: 'Tahun Bergabung Peserta',
      type: "pie",
      label: {
        position: 'inside',
        formatter: '{d}%',
      },
      encode: {
        itemName: 'periode',
        value: 'jumlah'
      },
      top: "0%",
      center: ['50%', '50%'],
      itemStyle: {
        shadowBlur: 6,
        shadowOffsetX: 0,
        shadowColor: 'rgba(0, 0, 0, 0.3)'
      }
    }]
  }
}

export function getDataUsaha(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.value.status + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
    },
    legend: {
      orient: "horizontal",
      left: "center",
      bottom: "bottom",
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [{
      name: 'Peserta',
      type: "pie",
      label: {
        position: 'inside',
        formatter: '{d}%',
      },
      encode: {
        itemName: 'status',
        value: 'jumlah'
      },
      top: "0%",
      center: ['50%', '50%'],
      itemStyle: {
        shadowBlur: 6,
        shadowOffsetX: 0,
        shadowColor: 'rgba(0, 0, 0, 0.3)'
      }
    }]
  }
}

export function getPsJk(data){
  return{
    tooltip: {
      trigger: 'item'
    },
    legend: {
      top: 'bottom'
    },
    dataset: {
      dimensions: ['jenis_kelamin', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Pangsa Pasar Berdasarkan Jenis Kelamin',
        type: 'pie',
        radius: ['58%', '90%'],
        avoidLabelOverlap: false,
        itemStyle: {
          borderRadius: 10,
          borderColor: '#fff',
          borderWidth: 2
        },
        label: {
          show: false,
          position: 'center',
          // formatter: '{@jumlah}',
          formatter: function (item) {
            return item.data.jenis_kelamin + '\n' + '--------' + '\n' + item.data.jumlah
          },
          // position: 'inside',
          // color: 'black'
        },
        emphasis: {
          label: {
            show: true,
            fontSize: '20',
            fontWeight: 'bold'
          }
        },
        labelLine: {
          show: false
        },
        encode: {
          itemName: 'jenis_kelamin',
          value: 'jumlah'
        },
      }
    ]
  }
}

export function getPsUsia(data){
  return{
    tooltip: {
      trigger: 'item'
    },
    legend: {
      top: 'bottom'
    },
    dataset: {
      dimensions: ['usia', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Pangsa Pasar Berdasarkan Usia',
        type: 'pie',
        radius: ['58%', '90%'],
        avoidLabelOverlap: false,
        itemStyle: {
          borderRadius: 10,
          borderColor: '#fff',
          borderWidth: 2
        },
        label: {
          show: false,
          position: 'center',
          // formatter: '{@jumlah}',
          formatter: function (item) {
            return item.data.usia + '\n' + '------------' + '\n' + item.data.jumlah
          },
          // position: 'inside',
          // color: 'black'
        },
        emphasis: {
          label: {
            show: true,
            fontSize: '18',
            fontWeight: 'bold'
          }
        },
        labelLine: {
          show: false
        },
        encode: {
          itemName: 'usia',
          value: 'jumlah'
        },
      }
    ]
  }
}

export function getPsEkomoni(data){
  return{
    tooltip: {
      trigger: 'item'
    },
    legend: {
      top: 'bottom'
    },
    dataset: {
      dimensions: ['ekonomi', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Pangsa Pasar Berdasarkan Ekomoni',
        type: 'pie',
        radius: ['58%', '90%'],
        avoidLabelOverlap: false,
        itemStyle: {
          borderRadius: 10,
          borderColor: '#fff',
          borderWidth: 2
        },
        label: {
          show: false,
          position: 'center',
          // formatter: '{@jumlah}',
          formatter: function (item) {
            return item.data.ekonomi + '\n' + '-------------' + '\n' + item.data.jumlah
          },
          // position: 'inside',
          // color: 'black'
        },
        emphasis: {
          label: {
            show: true,
            fontSize: '14',
            fontWeight: 'bold'
          }
        },
        labelLine: {
          show: false
        },
        encode: {
          itemName: 'ekonomi',
          value: 'jumlah'
        },
      }
    ]
  }
}

export function GrafikBarPS(data){

  return {
    tooltip: {
        trigger: 'axis',
        axisPointer: {
            type: 'shadow'
        }
    },
    grid: {
        left: '5%',
        top: '20%',
        right: '15%',
        bottom: '5%',
        containLabel: true
    },
    xAxis: {
      type: 'category',
      name: 'Status',
      axisTick: {
          alignWithLabel: true
      }
    },
    yAxis: { name: 'Jumlah' },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [{ type: 'bar' }]
  }
}

export function PiePangsaPasar(data) {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.value.status + ': ' + item.value.jumlah + ' (' + item.percent + '%)'
      }
    },
    legend: {
      orient: "horizontal",
      left: "center",
      bottom: "bottom",
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [{
      name: 'Peserta',
      type: "pie",
      label: {
        position: 'inside',
        formatter: '{d}%',
      },
      encode: {
        itemName: 'status',
        value: 'jumlah'
      },
      top: "0%",
      center: ['50%', '50%'],
      itemStyle: {
        shadowBlur: 6,
        shadowOffsetX: 0,
        shadowColor: 'rgba(0, 0, 0, 0.3)'
      }
    }]
  }
}

export function getPeralatanUsaha(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'right',
      inverse: true,
      formatter: '{@jumlah}',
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
    dataset: {
      dimensions: ['name', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
    },
    grid: {
      left: '20%',
      right: 80,
      bottom: 40
    },
    xAxis: {
      type: 'value',
      name: 'Jumlah',
      nameTextStyle: {
        fontSize: 11,
      },
      axisLabel: {
        fontSize: 11,
        // rotate: 55,
        margin: 10
      }
    },
    yAxis: {
      type: 'category',
      name: 'Pendidikan',
      nameTextStyle: {
        fontSize: 11,
      },
      axisLabel: {
        fontSize: 11,
      }
    },
    series: [{ type: 'bar', label: labelOption }]
  }
}

function formatRupiah(data) {
  numeral.locale('id');
  return numeral(data).format('0.0a');
}
