export function getGender(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top',
      // feature: {
      //   saveAsImage: { show: true, title: 'Download' }
      // },
    },
    dataset: {
      dimensions: ['gender', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Jenis Kelamin',
        type: 'pie',
        radius: '60%',
        encode: {
          itemName: 'gender',
          value: 'jumlah'
        },
        emphasis: {
          itemStyle: {
            shadowBlur: 10,
            shadowOffsetX: 0,
            shadowColor: 'rgba(0, 0, 0, 0.5)'
          }
        }
      }
    ]
  }
}


export function GetUsia(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      name: 'Access From',
      type: 'pie',
      radius: '60%',
      encode: {
        itemName: 'range_usia',
        value: 'jumlah'
      },
      emphasis: {
        itemStyle: {
          shadowBlur: 10,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.5)'
        }
      }
    }
  ]
  }
}



export function GetSkalaUsaha(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['skala_usaha', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Access From',
        type: 'pie',
        radius: '75%',
        encode: {
          itemName: 'skala_usaha',
          value: 'jumlah'
        },
        emphasis: {
          itemStyle: {
            shadowBlur: 10,
            shadowOffsetX: 0,
            shadowColor: 'rgba(0, 0, 0, 0.5)'
          }
        }
      }
    ]
  }
}


export function getPemilikUsaha(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['kepemilikan_usaha', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Access From',
        type: 'pie',
        radius: '75%',
        encode: {
          itemName: 'kepemilikan_usaha',
          value: 'jumlah'
        },
        emphasis: {
          itemStyle: {
            shadowBlur: 10,
            shadowOffsetX: 0,
            shadowColor: 'rgba(0, 0, 0, 0.5)'
          }
        }
      }
    ]
  }
}



export function getRamahLingkungan(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['penilaian', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Penilaian',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'penilaian',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}


export function getRating(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['penilaian', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Access From',
        type: 'pie',
        selectedMode: 'single',
        radius: [0, '30%'],
        label: {
          position: 'inner',
          fontSize: 14
        },
        labelLine: {
          show: false
        },
        encode: {
          itemName: 'penilaian',
          value: 'jumlah'
        },
      },
      {
        name: 'Rating Kurasi',
        type: 'pie',
        radius: ['45%', '60%'],
        labelLine: {
          length: 30
        },
        label: {
          formatter: '{a|{a}}{abg|}\n{hr|}\n  {b|{b}：}{d}%  ',
          backgroundColor: '#F6F8FC',
          borderColor: '#8C8D8E',
          borderWidth: 1,
          borderRadius: 4,
          rich: {
            a: {
              color: '#6E7079',
              lineHeight: 22,
              align: 'center'
            },
            hr: {
              borderColor: '#8C8D8E',
              width: '100%',
              borderWidth: 1,
              height: 0
            },
            b: {
              color: '#4C5058',
              fontSize: 14,
              fontWeight: 'bold',
              lineHeight: 33
            },
            per: {
              color: '#fff',
              backgroundColor: '#4C5058',
              padding: [3, 4],
              borderRadius: 4
            }
          }
        },
        encode: {
          itemName: 'penilaian',
          value: 'jumlah'
        },
      }
    ]
  }
}



export function getRekomendasi(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['rekomendasi', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Nightingale Chart',
        type: 'pie',
        radius: [50, 150],
        center: ['50%', '50%'],
        roseType: 'area',
        itemStyle: {
          borderRadius: 8
        },
        encode: {
          itemName: 'rekomendasi',
          value: 'jumlah'
          },
      }
    ]
  }
}



export function getFoodGrade(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['penilaian', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Penilaian',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'penilaian',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}


export function getKemasanPlastik(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['penilaian', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Penilaian',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'penilaian',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getRasamakanan(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['rasa_produk', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'rasa produk',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'rasa_produk',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getKualitasmakanan(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['kualitas_produk', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Kualitas produk',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'kualitas_produk',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}


export function getKualitasJahitan(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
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
      dimensions: ['kualitas_produk', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'rasa produk',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'kualitas_produk',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getMaterialFood(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['materialfood', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'materialfood',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'materialfood',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}


export function getMaterialPlastik(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['packing', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'packing',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'packing',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}


export function getPendidikan(data) {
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
      left: 'center'
    },
    grid: {
      left: 100,
      right: 80,
      bottom: 40
    },
    xAxis: {
      type: 'value',
      name: 'Jumlah',
      nameTextStyle: {
        fontSize: 11
      },
      axisLabel: {
        fontSize: 11,
        // rotate: 55,
        margin: 10
      }
    },
    yAxis: {
      type: 'category',
      name: 'Data',
      nameTextStyle: {
        fontSize: 11
      },
      axisLabel: {
        fontSize: 11
      }
    },
    series: [{ type: 'bar', label: labelOption }]
  }
}


export function getPlace(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '90',
      formatter: '{@jumlah}',
      fontSize: 9,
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
      left: 'center'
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

// Detail
// 1. Pendaftaran
export function getDetailRealisasi(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'line',
      name: [...new Set(data.map(v => v.status_peserta))].pop(),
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
        type: 'solid'
      },
      emphasis: {
        scale: true,
        lineStyle: {
          width: 'bolder'
        }
      }
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status_peserta))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      feature: {
        saveAsImage: { show: true, title: 'Download' }
      },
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
      data: data[0].map(v => v.tahun),
      boundaryGap: false,
      axisLine: {
        lineStyle: {
          color: '#727B84'
        }
      },
      axisLabel: {
        color: '#727B84'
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
        show: false
      }
    },
    series: series,
    axisPointer: [
      {
        show: 'auto',
        type: 'line',
        lineStyle: {
          color: '#999',
          width: 1,
          type: 'dashed'
        }
      }
    ]
  }
}

export function getSeriesPendamping(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status Peserta',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        top: '0%',
        center: ['50%', '50%']
      }
    ]
  }
}

// 2. Pelatihan
export function getPesertaAPBD(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaKolaborasi(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaWuib(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPelatihanDilaksanakan(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.jenis))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.jenis))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaPendampingan(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaPerijinan(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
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
    dataset: {
      dimensions: ['tahun', 'jumlah'],
      source: data
    },
    title: {
      left: 'center'
    },
    xAxis: {
      type: 'category',
      name: 'Perizinan',
      axisLabel: {
        fontSize: 9,
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getPesertaJenisPerijinan(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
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
    dataset: {
      dimensions: ['kode', 'jumlah'],
      source: data
    },
    title: {
      left: 'center'
    },
    xAxis: {
      type: 'category',
      name: 'Peserta',
      axisLabel: {
        fontSize: 10,
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getPesertaPemasaran(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaPemasaranHasNoDetails(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaEventPemasaran(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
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
    dataset: {
      dimensions: ['tahun', 'jumlah'],
      source: data
    },
    title: {
      left: 'center'
    },
    xAxis: {
      type: 'category',
      name: 'Event',
      axisLabel: {
        fontSize: 9,
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getPesertaPelaporanKeuangan(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '0',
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
    dataset: {
      dimensions: ['tahun', 'jumlah'],
      source: data
    },
    title: {
      left: 'center'
    },
    xAxis: {
      type: 'category',
      name: 'Peserta',
      axisLabel: {
        fontSize: 10,
        rotate: 0,
        margin: 10
      }
    },
    yAxis: { name: 'Jumlah' },
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getPesertaPelaporanKeuanganHasNoDetails(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaPerizinanHasNoDetail(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPelatihanHasNoDetails(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}
export function getPesertaPendampinganHasNoDetails(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaHasNoDetail(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaPemodalan(data, tahun = null) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top'
    }
  }

  var series = []
  series = data.map(function(data) {
    return {
      type: 'bar',
      name: [...new Set(data.map(v => v.status))].pop(),
      data: data.map(v => v.jumlah),
      label: labelOption,
      smooth: true,
      legendHoverLink: true
    }
  })

  var legend = []
  legend = data.map(function(data) {
    return [...new Set(data.map(v => v.status))].pop()
  })

  return {
    tooltip: {
      trigger: 'axis',
      show: true,
      showContent: true,
      displayMode: 'single',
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
      top: 'top'
    },
    toolbox: {
      show: true,
      orient: 'vertical',
      left: 'right',
      top: 'top'
    },
    xAxis: {
      show: true,
      type: 'category',
      data: data[0].map(v => v.tahun)
    },
    yAxis: {
      show: true
    },
    series: series
  }
}

export function getPesertaWilayah(data) {
  var labelOption = {
    normal: {
      show: true,
      position: 'top',
      distance: '20',
      align: 'center',
      verticalAlign: 'middle',
      rotate: '90',
      formatter: '{@jumlah}',
      fontSize: 9,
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
      dimensions: ['kecamatan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center'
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

export function getVerifikasi(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        color: ['#7ED3F4', '#FF7070', '#5C7BD9', '#FFDC60', '#9BDB7D'],
        top: '20%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getNominalPengajuan(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        color: ['#7ED3F4', '#FF7070', '#5C7BD9', '#FFDC60', '#9BDB7D'],
        top: '20%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getJangkaWaktu(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        color: ['#2C3531', '#116466', '#D9B08C', '#FFCB9A', '#D1E8E2'],
        top: '20%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getQrisSudin(data, tahun = '') {
  return {
    tooltip: {
      trigger: 'item',
      formatter: function(item) {
        return (
          item.seriesName +
          ' <br/>' +
          item.name +
          ': ' +
          item.value.jumlah +
          ' (' +
          item.percent +
          '%)'
        )
      }
    },
    legend: {
      orient: 'horizontal',
      left: 'center',
      bottom: 'bottom'
    },
    dataset: {
      dimensions: ['status', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Status',
        type: 'pie',
        label: {
          position: 'inside',
          formatter: '{d}%'
        },
        encode: {
          itemName: 'status',
          value: 'jumlah'
        },
        color: ['#7ED3F4', '#FF7070', '#5C7BD9', '#FFDC60', '#9BDB7D'],
        top: '20%',
        center: ['50%', '50%'],
        itemStyle: {
          shadowBlur: 6,
          shadowOffsetX: 0,
          shadowColor: 'rgba(0, 0, 0, 0.3)'
        }
      }
    ]
  }
}

export function getTransaksiSudin(data) {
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
      left: 'center'
    },
    grid: {
      left: 100,
      right: 80,
      bottom: 40
    },
    xAxis: {
      type: 'value',
      name: 'Jumlah',
      nameTextStyle: {
        fontSize: 11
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
        fontSize: 11
      },
      axisLabel: {
        fontSize: 11
      }
    },
    series: [{ type: 'bar', label: labelOption }]
  }
}

export function getTransaksiEvent(data) {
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
      left: 'center'
    },
    grid: {
      left: 100,
      right: 80,
      bottom: 40
    },
    xAxis: {
      type: 'value',
      name: 'Jumlah',
      nameTextStyle: {
        fontSize: 11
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
        fontSize: 11
      },
      axisLabel: {
        fontSize: 11
      }
    },
    series: [{ type: 'bar', label: labelOption }]
  }
}
