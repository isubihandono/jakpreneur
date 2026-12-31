export function getRekrutmenTahapan(data, tahun = '') {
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
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['tahapan', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      // text: 'Jumlah Peserta Tiap Tahapan Rekrutmen',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      bottom: 96,
      right: 65
    },
    xAxis: {
      type: 'category',
      name: 'Tahapan',
      axisLabel: {
        rotate: 0,
        margin: 15
      }
    },
    // Declare Y axis, which is a value axis.
    yAxis: { name: 'Peserta' },
    // Declare several series, each of them mapped to a
    // column of the dataset by default.
    series: [{ type: 'bar', label: labelOption }]
  }
}


export function getRekrutmenSkpd(data, tahun = '') {
  var labelOption = {
    normal: {
      show: true,
      position: 'right',
      verticalAlign: 'middle',
      rotate: '0',
      formatter: '{@jumlah}',
      fontSize: 16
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
        saveAsImage: { show: true, title: 'Download' }
      },
    },
    dataset: {
      dimensions: ['skpd', 'jumlah'],
      source: data
    },
    title: {
      left: 'center',
      // text: 'Jumlah Peserta per SKPD',
      subtext: tahun
    },
    // Declare X axis, which is a category axis, mapping
    // to the first column by default.
    grid: {
      left: 210
    },
    yAxis: {
      type: 'category',
      name: 'SKPD',
      axisLabel: {
        interval: 0,
        fontSize: 10,
        margin: 15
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
