(function (global, factory) {
  typeof exports === 'object' && typeof module !== 'undefined' ? module.exports = factory() :
    typeof define === 'function' && define.amd ? define('objectToFormData', factory) :
      (global.objectToFormData = factory());
}(this, (function () {
  'use strict';

  function isUndefined(value) {
    return value === undefined
  }

  function isNull(value) {
    return value === null
  }

  function isBoolean(value) {
    return typeof value === 'boolean'
  }

  function isObject(value) {
    return value === Object(value)
  }

  function isArray(value) {
    return Array.isArray(value)
  }

  function isFile(value) {
    return value instanceof File
  }

  function isDate(value) {
    return value instanceof Date
  }

  function objectToFormData (obj, fd, pre) {
    fd = fd || new FormData();

    if (isUndefined(obj)) {
      return fd
    } else if (isArray(obj) && obj.length > 0) {
      // console.log('ARRAY:'+pre);
      obj.forEach(function (value,index) {
        var key = pre + '['+ index +']';
        objectToFormData(value, fd, key);
      });
    } else if (isObject(obj) && !isArray(obj) && !isFile(obj) && !isDate(obj)) {
      // console.log('OBJECT:'+pre);
      Object.keys(obj).forEach(function (prop) {
        var value = obj[prop];

        var key = pre ? (pre + '[' + prop + ']') : prop;

        objectToFormData(value, fd, key);
      });
    } else if (isNull(obj)) {
      // console.log('NULL:'+pre);
      fd.append(pre, '');
    } else if (isBoolean(obj)) {
      fd.append(pre, obj ? 1 : 0);
    }
    else {
      // console.log('STRING:'+pre);
      fd.append(pre, obj);
    }

    return fd
  }

  return objectToFormData;

})));
