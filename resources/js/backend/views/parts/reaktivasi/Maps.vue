<template>
  <div>
    <span id="searchMapEsri" @click="changeSearch" style="display:none;"></span>
  </div>
</template>

<script>
import { loadModules } from 'esri-loader'

export default {
  name: 'Maps',
  props: {
    model: {
      type: Object,
      default: () => {},
    },
  },
  data() {
    return {
      lat: null,
      long: null,
    }
  },
  mounted() {
    // lazy load the required ArcGIS API for JavaScript modules and CSS
    var vm = this
    loadModules(
      [
        'esri/Map',
        'esri/views/MapView',
        'esri/layers/FeatureLayer',
        'esri/widgets/Search',
        'esri/tasks/Locator',
        'dojo/on',
        'dojo/dom',
        'dojo/domReady!',
      ],
      { css: true }
    ).then(([ArcGISMap, MapView, FeatureLayer, Search, Locator, on, dom]) => {
      const map = new ArcGISMap({
        basemap: 'hybrid',
      })

      this.view = new MapView({
        container: this.$el,
        map: map,
        center: [-6.233, 106.856],
        zoom: 18,
        extent: {
          // autocasts as new Extent()
          xmin: 1.1892689809303463e7,
          ymin: -689545.3946726251,
          xmax: 1.1893178844948199e7,
          ymax: -689026.5563016151,
          spatialReference: 3857,
        },
      })

      const featureLayer = new FeatureLayer({
        url: 'https://jakartasatu.jakarta.go.id/server/rest/services/DCKTRP/Peta_Dasar_Update_2019/MapServer',
        mode: 'on-the-ground',
      })

      map.add(featureLayer)

      var searchWidget = new Search({
        sources: [
          {
            locator: new Locator({
              url: 'https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer',
            }),
            countryCode: 'ID',
            singleLineFieldName: 'SingleLine',
            name: 'Custom Geocoding Service',
            localSearchOptions: {
              minScale: 300000,
              distance: 50000,
            },
            placeholder: 'Alamat Usaha Anda ...',
            maxResults: 3,
            maxSuggestions: 6,
            suggestionsEnabled: true,
            minSuggestCharacters: 0,
          },
        ],
        view: this.view,
        container: 'search-container',
        includeDefaultSources: false,
      })
      this.view.ui.add(searchWidget, 'top-right')

      setTimeout(() => {
        this.hideButtonSearch()
      }, 2000)
      //action search
      searchWidget.on('search-complete', function (event) {
        vm.setLatLong(
          event.results[0].results[0].feature.geometry.latitude,
          event.results[0].results[0].feature.geometry.longitude
        )
      }) //end action search
    })
  },
  beforeDestroy() {
    // if (this.view) {
    //   // destroy the map view
    //   this.view.container = null
    // }
  },
  updated() {
      this.hideButtonSearch()
  },
  methods: {
    setLatLong(lat, long) {
      this.model.alamat_usaha.geotagging = lat + ', ' + long
    },
    hideButtonSearch() {
    //hide button search esri for class esri-search__submit-button add style
    var buttonSearch = document.getElementsByClassName('esri-search__submit-button')[0]
    //add style button search
    buttonSearch.style.display = 'none'
    },
    changeSearch(){
      // lazy load the required ArcGIS API for JavaScript modules and CSS
      var vm = this
        loadModules(
          [
            'esri/Map',
            'esri/views/MapView',
            'esri/layers/FeatureLayer',
            'esri/widgets/Search',
            'esri/tasks/Locator',
            'dojo/on',
            'dojo/dom',
            'dojo/domReady!',
          ],
          { css: true }
        ).then(([ArcGISMap, MapView, FeatureLayer, Search, Locator, on, dom]) => {
          const map = new ArcGISMap({
            basemap: 'hybrid',
          })

          this.view = new MapView({
            container: this.$el,
            map: map,
            center: [-6.233, 106.856],
            zoom: 18,
            extent: {
              // autocasts as new Extent()
              xmin: 1.1892689809303463e7,
              ymin: -689545.3946726251,
              xmax: 1.1893178844948199e7,
              ymax: -689026.5563016151,
              spatialReference: 3857,
            },
          })

          const featureLayer = new FeatureLayer({
            url: 'https://jakartasatu.jakarta.go.id/server/rest/services/DCKTRP/Peta_Dasar_Update_2019/MapServer',
            mode: 'on-the-ground',
          })

          map.add(featureLayer)

          var searchWidget = new Search({
            sources: [
              {
                locator: new Locator({
                  url: 'https://geocode.arcgis.com/arcgis/rest/services/World/GeocodeServer',
                }),
                countryCode: 'ID',
                singleLineFieldName: 'SingleLine',
                name: 'Custom Geocoding Service',
                localSearchOptions: {
                  minScale: 300000,
                  distance: 50000,
                },
                placeholder: 'Alamat Usaha Anda ...',
                maxResults: 3,
                maxSuggestions: 6,
                suggestionsEnabled: true,
                minSuggestCharacters: 0,
              },
            ],
            view: this.view,
            container: 'search-container',
            includeDefaultSources: false,
          })
          this.view.ui.add(searchWidget, 'top-right')

          setTimeout(() => {
            this.hideButtonSearch()
          }, 2000)
          //action search
          let formatAddress = this.model.alamat_usaha.alamat_usaha + ', RT '+ this.model.alamat_usaha.no_rt + ', RW '+ this.model.alamat_usaha.no_rw + ', '+ this.model.alamat_usaha.kelurahan.nama + ', '+ this.model.alamat_usaha.kecamatan.nama;
          searchWidget.search(formatAddress)
          searchWidget.on('search-complete', function (event) {
            vm.setLatLong(
              event.results[0].results[0].feature.geometry.latitude,
              event.results[0].results[0].feature.geometry.longitude
            )
          }) //end action search
        })
    }
  },
}
</script>

<style scoped>
div {
  padding: 0;
  margin: 0;
  width: 100%;
  height: 100%;
}
.esri-search__submit-button {
  display: none !important;
}
</style>
