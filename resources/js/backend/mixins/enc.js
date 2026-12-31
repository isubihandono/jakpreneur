import Hashids from "hashids"
export default {
  data() {
    return {}
  },
  methods: {
    encryptParams(str) {
      const hashids = new Hashids(btoa(this.$app.appName), 5) // pad to length 10
      var hex = Buffer(str).toString("hex")
      let encdd = hashids.encodeHex(hex)
      return encdd
    },
    decryptParams(str) {
      const hashids = new Hashids(btoa(this.$app.appName), 5) // pad to length 10
      let dcdd = hashids.decodeHex(str)
      let toString = this.hex2Str(dcdd)
      return toString
    },
    hex2Str(hex) {
      var string = ""
      for (var i = 0; i < hex.length; i += 2) {
        string += String.fromCharCode(parseInt(hex.substr(i, 2), 16))
      }
      return string
    },
  }
}
