var numeral = require('numeral');

export function getCountPeserta(tahun, data) {
  var labelOption = {
    normal: {
      show: true,
      formatter: function convertToRupiah(jumlah) {
        var angka = jumlah.data
        return angka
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
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function (jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + v.data+ ' peserta' + '<br/>') + '</div>'
        var string = text.toString().split(",").join("")
        return string
      },
      displayMode: "single",
      backgroundColor: '#FFFADD',
      borderColor: '#22668D',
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

export function getOmset(tahun, data) {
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
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function (jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + numeral(v.data).format('$0,0') + '<br/>') + '</div>'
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

export function getOmsetQris(tahun, data) {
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
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      formatter: function (jumlah) {
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + numeral(v.data).format('$0,0') + '<br/>') + '</div>'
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

export function getIndikatorPersentase(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'inside',
      formatter: '{d}%',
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


// SKPD Event
// -----------------------------------------------------
export function getSkpdPembina(data, sumData, tahun = '') {
  var labelOption = {
    normal: {
      show: false,
      formatter: '{b}: {d}%',
      // rotate:3,
      // padding:10,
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
      subtext: sumData + ' - ' + '(' + tahun + ')' ,
      x: 'center'
    },
    tooltip: {
      trigger: 'item',
      formatter: function (item) {
        return item.seriesName + ' <br/>' + item.name + ' (' + item.percent + '%)'
      }
      // formatter: '{a} <br/>{b} : {c} ({d}%)'
    },
    legend: {
      orient: 'vertical',
      left: 'left',
      top: 'bottom',
      position: 'left',
      itemlayout: 'vertical'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      feature: {
        // saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['skpd', 'jumlah', 'skpdlegend'],
      source: data
    },
    series: [
      {
        name: 'Skpd Pembina',
        type: 'pie',
        radius: '43%',
        center: ['73%', '35%'],
        label: labelOption,
        encode: {
          itemName: 'skpdlegend',
          value: 'jumlah'
        },
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        },
        options: {
          scales: {
            y: {
              min: 20,
              max: 80,
            },
            y2: {
              position: 'right',
              min: -5,
              max: 5
            },
            plugins: {
              zoom: {
                limits: {
                  y: {min: 0, max: 100},
                  y2: {min: -5, max: 5}
                },
              }
            }
          }
        }
      }
    ]
  }
}

// Top 5 Merchant
export function getTop5Merchant(data, year = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '50',
      color: '#000',
      // formatter: 100000,
      formatter: function convertToRupiah(item) {
        var angka = item.data.jumlah
        return formatRupiah(angka)
      },
      distance: '43',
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
      dimensions: ['nama_merchant', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      // text: 'Top 5 Merchant',
      subtext: year
    },
    grid: {
      bottom: 75,
      left:90
    },
    xAxis: {
      type: 'category',
      name: 'Merchant',
      axisLabel: {
        rotate: 30,
        margin: 10,
        formatter: function (value) {
          value = value.toLowerCase().toString()
          return value.charAt(0).toUpperCase() + value.slice(1)
        }
      },
    },
    yAxis: { name: 'Nominal' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#D53A35']
    }]
  }
}

// Top 5 Transaksi
export function getTop5Transaksi(data, year = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'left',
      verticalAlign: 'middle',
      rotate: '55',
      color: '#000',
      paddingleft:'5',
      // formatter: formatRupiah(data.jumlah),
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
      dimensions: ['nama_merchant', 'jumlah'],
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
      subtext: year
    },
    grid: {
      bottom: 95,
      left:95
    },
    xAxis: {
      type: 'category',
      name: 'Merchant',
      axisLabel: {
        rotate: 40,
        margin: 10
      }
    },
    yAxis: { name: 'Transaksi' },
    series: [{
      type: 'bar',
      label: labelOption,
      color: ['#F6635C']
    }]
  }
}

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

// Omset Qris START
export function getIndikatorOmsetQris(data, tahun = '') {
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
      color: ['#D53A35'],
      options: {
        plugins: {
          zoom: {
            zoom: {
              wheel: {
                enabled: true,
              },
              pinch: {
                enabled: true
              },
              mode: 'xy',
            }
          }
        }
      }
    }]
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

// Omset Qris END
function formatRupiah(data) {
  numeral.locale('id');
  return numeral(data).format('0.0a');
}
