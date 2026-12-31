var numeral = require('numeral');

export function getKurasi(tahun, data) {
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

  var series = []
  series = data.map(function (data) {
    return {
      type: 'bar',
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
        let text = '<div class="text-left">' + '<span class="font-weight-bold">' + jumlah[0].name + '</span><br/>' + jumlah.map(v => v.marker + v.seriesName + ' : ' + v.data + ' Kurasi<br/>') + '</div>'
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

export function getJenisKurasi(tahun, data) {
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
      dimensions: ['jenis', 'jumlah'],
      source: data
    },
    series: [
      {
        name: 'Jenis Kurasi',
        type: 'pie',
        radius: '65%',
        center: ['50%', '45%'],
        label: labelOption,
        encode: {
          itemName: 'jenis',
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
