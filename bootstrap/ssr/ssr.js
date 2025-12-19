import { Link, useForm, Head, createInertiaApp } from "@inertiajs/vue3";
import createServer from "@inertiajs/vue3/server";
import { renderToString } from "@vue/server-renderer";
import { mergeProps, useSSRContext, inject, ref, unref, withCtx, createVNode, createTextVNode, toDisplayString, onMounted, onUnmounted, watch, nextTick, createBlock, openBlock, Fragment, renderList, createCommentVNode, computed, provide, resolveDynamicComponent, toHandlers, createSSRApp, h as h$1 } from "vue";
import { ssrRenderAttrs, ssrRenderAttr, ssrInterpolate, ssrRenderComponent, ssrRenderList, ssrRenderClass, ssrRenderStyle, ssrRenderTeleport, ssrIncludeBooleanAttr, ssrRenderVNode } from "vue/server-renderer";
import gsap from "gsap";
import { ScrollTrigger } from "gsap/ScrollTrigger.js";
import { PerfectScrollbar } from "vue3-perfect-scrollbar";
import { ScrollToPlugin } from "gsap/ScrollToPlugin.js";
function t() {
  return t = Object.assign ? Object.assign.bind() : function(t3) {
    for (var e2 = 1; e2 < arguments.length; e2++) {
      var o2 = arguments[e2];
      for (var n2 in o2) ({}).hasOwnProperty.call(o2, n2) && (t3[n2] = o2[n2]);
    }
    return t3;
  }, t.apply(null, arguments);
}
const e = String.prototype.replace, o = /%20/g, n = { RFC1738: function(t3) {
  return e.call(t3, o, "+");
}, RFC3986: function(t3) {
  return String(t3);
} };
var r = "RFC3986";
const i = Object.prototype.hasOwnProperty, s = Array.isArray, u = function() {
  const t3 = [];
  for (let e2 = 0; e2 < 256; ++e2) t3.push("%" + ((e2 < 16 ? "0" : "") + e2.toString(16)).toUpperCase());
  return t3;
}(), l = function t2(e2, o2, n2) {
  if (!o2) return e2;
  if ("object" != typeof o2) {
    if (s(e2)) e2.push(o2);
    else {
      if (!e2 || "object" != typeof e2) return [e2, o2];
      (n2 && (n2.plainObjects || n2.allowPrototypes) || !i.call(Object.prototype, o2)) && (e2[o2] = true);
    }
    return e2;
  }
  if (!e2 || "object" != typeof e2) return [e2].concat(o2);
  let r2 = e2;
  return s(e2) && !s(o2) && (r2 = function(t3, e3) {
    const o3 = e3 && e3.plainObjects ? /* @__PURE__ */ Object.create(null) : {};
    for (let e4 = 0; e4 < t3.length; ++e4) void 0 !== t3[e4] && (o3[e4] = t3[e4]);
    return o3;
  }(e2, n2)), s(e2) && s(o2) ? (o2.forEach(function(o3, r3) {
    if (i.call(e2, r3)) {
      const i2 = e2[r3];
      i2 && "object" == typeof i2 && o3 && "object" == typeof o3 ? e2[r3] = t2(i2, o3, n2) : e2.push(o3);
    } else e2[r3] = o3;
  }), e2) : Object.keys(o2).reduce(function(e3, r3) {
    const s2 = o2[r3];
    return e3[r3] = i.call(e3, r3) ? t2(e3[r3], s2, n2) : s2, e3;
  }, r2);
}, c = 1024, a = function(t3, e2) {
  return [].concat(t3, e2);
}, f = function(t3, e2) {
  if (s(t3)) {
    const o2 = [];
    for (let n2 = 0; n2 < t3.length; n2 += 1) o2.push(e2(t3[n2]));
    return o2;
  }
  return e2(t3);
}, p = Object.prototype.hasOwnProperty, y = { brackets: function(t3) {
  return t3 + "[]";
}, comma: "comma", indices: function(t3, e2) {
  return t3 + "[" + e2 + "]";
}, repeat: function(t3) {
  return t3;
} }, d = Array.isArray, h = Array.prototype.push, b = function(t3, e2) {
  h.apply(t3, d(e2) ? e2 : [e2]);
}, m = Date.prototype.toISOString, g = { addQueryPrefix: false, allowDots: false, allowEmptyArrays: false, arrayFormat: "indices", charset: "utf-8", charsetSentinel: false, delimiter: "&", encode: true, encodeDotInKeys: false, encoder: function(t3, e2, o2, n2, r2) {
  if (0 === t3.length) return t3;
  let i2 = t3;
  if ("symbol" == typeof t3 ? i2 = Symbol.prototype.toString.call(t3) : "string" != typeof t3 && (i2 = String(t3)), "iso-8859-1" === o2) return escape(i2).replace(/%u[0-9a-f]{4}/gi, function(t4) {
    return "%26%23" + parseInt(t4.slice(2), 16) + "%3B";
  });
  let s2 = "";
  for (let t4 = 0; t4 < i2.length; t4 += c) {
    const e3 = i2.length >= c ? i2.slice(t4, t4 + c) : i2, o3 = [];
    for (let t5 = 0; t5 < e3.length; ++t5) {
      let n3 = e3.charCodeAt(t5);
      45 === n3 || 46 === n3 || 95 === n3 || 126 === n3 || n3 >= 48 && n3 <= 57 || n3 >= 65 && n3 <= 90 || n3 >= 97 && n3 <= 122 || "RFC1738" === r2 && (40 === n3 || 41 === n3) ? o3[o3.length] = e3.charAt(t5) : n3 < 128 ? o3[o3.length] = u[n3] : n3 < 2048 ? o3[o3.length] = u[192 | n3 >> 6] + u[128 | 63 & n3] : n3 < 55296 || n3 >= 57344 ? o3[o3.length] = u[224 | n3 >> 12] + u[128 | n3 >> 6 & 63] + u[128 | 63 & n3] : (t5 += 1, n3 = 65536 + ((1023 & n3) << 10 | 1023 & e3.charCodeAt(t5)), o3[o3.length] = u[240 | n3 >> 18] + u[128 | n3 >> 12 & 63] + u[128 | n3 >> 6 & 63] + u[128 | 63 & n3]);
    }
    s2 += o3.join("");
  }
  return s2;
}, encodeValuesOnly: false, format: r, formatter: n[r], indices: false, serializeDate: function(t3) {
  return m.call(t3);
}, skipNulls: false, strictNullHandling: false }, w = {}, v = function(t3, e2, o2, n2, r2, i2, s2, u2, l2, c2, a2, p2, y2, h2, m2, j2, $2, E2) {
  let O2 = t3, T2 = E2, R2 = 0, S2 = false;
  for (; void 0 !== (T2 = T2.get(w)) && !S2; ) {
    const e3 = T2.get(t3);
    if (R2 += 1, void 0 !== e3) {
      if (e3 === R2) throw new RangeError("Cyclic object value");
      S2 = true;
    }
    void 0 === T2.get(w) && (R2 = 0);
  }
  if ("function" == typeof c2 ? O2 = c2(e2, O2) : O2 instanceof Date ? O2 = y2(O2) : "comma" === o2 && d(O2) && (O2 = f(O2, function(t4) {
    return t4 instanceof Date ? y2(t4) : t4;
  })), null === O2) {
    if (i2) return l2 && !j2 ? l2(e2, g.encoder, $2, "key", h2) : e2;
    O2 = "";
  }
  if ("string" == typeof (I2 = O2) || "number" == typeof I2 || "boolean" == typeof I2 || "symbol" == typeof I2 || "bigint" == typeof I2 || function(t4) {
    return !(!t4 || "object" != typeof t4 || !(t4.constructor && t4.constructor.isBuffer && t4.constructor.isBuffer(t4)));
  }(O2)) return l2 ? [m2(j2 ? e2 : l2(e2, g.encoder, $2, "key", h2)) + "=" + m2(l2(O2, g.encoder, $2, "value", h2))] : [m2(e2) + "=" + m2(String(O2))];
  var I2;
  const A2 = [];
  if (void 0 === O2) return A2;
  let D2;
  if ("comma" === o2 && d(O2)) j2 && l2 && (O2 = f(O2, l2)), D2 = [{ value: O2.length > 0 ? O2.join(",") || null : void 0 }];
  else if (d(c2)) D2 = c2;
  else {
    const t4 = Object.keys(O2);
    D2 = a2 ? t4.sort(a2) : t4;
  }
  const _2 = u2 ? e2.replace(/\./g, "%2E") : e2, k = n2 && d(O2) && 1 === O2.length ? _2 + "[]" : _2;
  if (r2 && d(O2) && 0 === O2.length) return k + "[]";
  for (let e3 = 0; e3 < D2.length; ++e3) {
    const f2 = D2[e3], g2 = "object" == typeof f2 && void 0 !== f2.value ? f2.value : O2[f2];
    if (s2 && null === g2) continue;
    const T3 = p2 && u2 ? f2.replace(/\./g, "%2E") : f2, S3 = d(O2) ? "function" == typeof o2 ? o2(k, T3) : k : k + (p2 ? "." + T3 : "[" + T3 + "]");
    E2.set(t3, R2);
    const I3 = /* @__PURE__ */ new WeakMap();
    I3.set(w, E2), b(A2, v(g2, S3, o2, n2, r2, i2, s2, u2, "comma" === o2 && j2 && d(O2) ? null : l2, c2, a2, p2, y2, h2, m2, j2, $2, I3));
  }
  return A2;
}, j = Object.prototype.hasOwnProperty, $ = Array.isArray, E = { allowDots: false, allowEmptyArrays: false, allowPrototypes: false, allowSparse: false, arrayLimit: 20, charset: "utf-8", charsetSentinel: false, comma: false, decodeDotInKeys: false, decoder: function(t3, e2, o2) {
  const n2 = t3.replace(/\+/g, " ");
  if ("iso-8859-1" === o2) return n2.replace(/%[0-9a-f]{2}/gi, unescape);
  try {
    return decodeURIComponent(n2);
  } catch (t4) {
    return n2;
  }
}, delimiter: "&", depth: 5, duplicates: "combine", ignoreQueryPrefix: false, interpretNumericEntities: false, parameterLimit: 1e3, parseArrays: true, plainObjects: false, strictNullHandling: false }, O = function(t3) {
  return t3.replace(/&#(\d+);/g, function(t4, e2) {
    return String.fromCharCode(parseInt(e2, 10));
  });
}, T = function(t3, e2) {
  return t3 && "string" == typeof t3 && e2.comma && t3.indexOf(",") > -1 ? t3.split(",") : t3;
}, R = function(t3, e2, o2, n2) {
  if (!t3) return;
  const r2 = o2.allowDots ? t3.replace(/\.([^.[]+)/g, "[$1]") : t3, i2 = /(\[[^[\]]*])/g;
  let s2 = o2.depth > 0 && /(\[[^[\]]*])/.exec(r2);
  const u2 = s2 ? r2.slice(0, s2.index) : r2, l2 = [];
  if (u2) {
    if (!o2.plainObjects && j.call(Object.prototype, u2) && !o2.allowPrototypes) return;
    l2.push(u2);
  }
  let c2 = 0;
  for (; o2.depth > 0 && null !== (s2 = i2.exec(r2)) && c2 < o2.depth; ) {
    if (c2 += 1, !o2.plainObjects && j.call(Object.prototype, s2[1].slice(1, -1)) && !o2.allowPrototypes) return;
    l2.push(s2[1]);
  }
  return s2 && l2.push("[" + r2.slice(s2.index) + "]"), function(t4, e3, o3, n3) {
    let r3 = n3 ? e3 : T(e3, o3);
    for (let e4 = t4.length - 1; e4 >= 0; --e4) {
      let n4;
      const i3 = t4[e4];
      if ("[]" === i3 && o3.parseArrays) n4 = o3.allowEmptyArrays && "" === r3 ? [] : [].concat(r3);
      else {
        n4 = o3.plainObjects ? /* @__PURE__ */ Object.create(null) : {};
        const t5 = "[" === i3.charAt(0) && "]" === i3.charAt(i3.length - 1) ? i3.slice(1, -1) : i3, e5 = o3.decodeDotInKeys ? t5.replace(/%2E/g, ".") : t5, s3 = parseInt(e5, 10);
        o3.parseArrays || "" !== e5 ? !isNaN(s3) && i3 !== e5 && String(s3) === e5 && s3 >= 0 && o3.parseArrays && s3 <= o3.arrayLimit ? (n4 = [], n4[s3] = r3) : "__proto__" !== e5 && (n4[e5] = r3) : n4 = { 0: r3 };
      }
      r3 = n4;
    }
    return r3;
  }(l2, e2, o2, n2);
};
function S(t3, e2) {
  const o2 = /* @__PURE__ */ function(t4) {
    return E;
  }();
  if ("" === t3 || null == t3) return o2.plainObjects ? /* @__PURE__ */ Object.create(null) : {};
  const n2 = "string" == typeof t3 ? function(t4, e3) {
    const o3 = { __proto__: null }, n3 = (e3.ignoreQueryPrefix ? t4.replace(/^\?/, "") : t4).split(e3.delimiter, Infinity === e3.parameterLimit ? void 0 : e3.parameterLimit);
    let r3, i3 = -1, s2 = e3.charset;
    if (e3.charsetSentinel) for (r3 = 0; r3 < n3.length; ++r3) 0 === n3[r3].indexOf("utf8=") && ("utf8=%E2%9C%93" === n3[r3] ? s2 = "utf-8" : "utf8=%26%2310003%3B" === n3[r3] && (s2 = "iso-8859-1"), i3 = r3, r3 = n3.length);
    for (r3 = 0; r3 < n3.length; ++r3) {
      if (r3 === i3) continue;
      const t5 = n3[r3], u2 = t5.indexOf("]="), l2 = -1 === u2 ? t5.indexOf("=") : u2 + 1;
      let c2, p2;
      -1 === l2 ? (c2 = e3.decoder(t5, E.decoder, s2, "key"), p2 = e3.strictNullHandling ? null : "") : (c2 = e3.decoder(t5.slice(0, l2), E.decoder, s2, "key"), p2 = f(T(t5.slice(l2 + 1), e3), function(t6) {
        return e3.decoder(t6, E.decoder, s2, "value");
      })), p2 && e3.interpretNumericEntities && "iso-8859-1" === s2 && (p2 = O(p2)), t5.indexOf("[]=") > -1 && (p2 = $(p2) ? [p2] : p2);
      const y2 = j.call(o3, c2);
      y2 && "combine" === e3.duplicates ? o3[c2] = a(o3[c2], p2) : y2 && "last" !== e3.duplicates || (o3[c2] = p2);
    }
    return o3;
  }(t3, o2) : t3;
  let r2 = o2.plainObjects ? /* @__PURE__ */ Object.create(null) : {};
  const i2 = Object.keys(n2);
  for (let e3 = 0; e3 < i2.length; ++e3) {
    const s2 = i2[e3], u2 = R(s2, n2[s2], o2, "string" == typeof t3);
    r2 = l(r2, u2, o2);
  }
  return true === o2.allowSparse ? r2 : function(t4) {
    const e3 = [{ obj: { o: t4 }, prop: "o" }], o3 = [];
    for (let t5 = 0; t5 < e3.length; ++t5) {
      const n3 = e3[t5], r3 = n3.obj[n3.prop], i3 = Object.keys(r3);
      for (let t6 = 0; t6 < i3.length; ++t6) {
        const n4 = i3[t6], s2 = r3[n4];
        "object" == typeof s2 && null !== s2 && -1 === o3.indexOf(s2) && (e3.push({ obj: r3, prop: n4 }), o3.push(s2));
      }
    }
    return function(t5) {
      for (; t5.length > 1; ) {
        const e4 = t5.pop(), o4 = e4.obj[e4.prop];
        if (s(o4)) {
          const t6 = [];
          for (let e5 = 0; e5 < o4.length; ++e5) void 0 !== o4[e5] && t6.push(o4[e5]);
          e4.obj[e4.prop] = t6;
        }
      }
    }(e3), t4;
  }(r2);
}
class I {
  constructor(t3, e2, o2) {
    var n2, r2;
    this.name = t3, this.definition = e2, this.bindings = null != (n2 = e2.bindings) ? n2 : {}, this.wheres = null != (r2 = e2.wheres) ? r2 : {}, this.config = o2;
  }
  get template() {
    const t3 = `${this.origin}/${this.definition.uri}`.replace(/\/+$/, "");
    return "" === t3 ? "/" : t3;
  }
  get origin() {
    return this.config.absolute ? this.definition.domain ? `${this.config.url.match(/^\w+:\/\//)[0]}${this.definition.domain}${this.config.port ? `:${this.config.port}` : ""}` : this.config.url : "";
  }
  get parameterSegments() {
    var t3, e2;
    return null != (t3 = null == (e2 = this.template.match(/{[^}?]+\??}/g)) ? void 0 : e2.map((t4) => ({ name: t4.replace(/{|\??}/g, ""), required: !/\?}$/.test(t4) }))) ? t3 : [];
  }
  matchesUrl(t3) {
    var e2;
    if (!this.definition.methods.includes("GET")) return false;
    const o2 = this.template.replace(/[.*+$()[\]]/g, "\\$&").replace(/(\/?){([^}?]*)(\??)}/g, (t4, e3, o3, n3) => {
      var r3;
      const i3 = `(?<${o3}>${(null == (r3 = this.wheres[o3]) ? void 0 : r3.replace(/(^\^)|(\$$)/g, "")) || "[^/?]+"})`;
      return n3 ? `(${e3}${i3})?` : `${e3}${i3}`;
    }).replace(/^\w+:\/\//, ""), [n2, r2] = t3.replace(/^\w+:\/\//, "").split("?"), i2 = null != (e2 = new RegExp(`^${o2}/?$`).exec(n2)) ? e2 : new RegExp(`^${o2}/?$`).exec(decodeURI(n2));
    if (i2) {
      for (const t4 in i2.groups) i2.groups[t4] = "string" == typeof i2.groups[t4] ? decodeURIComponent(i2.groups[t4]) : i2.groups[t4];
      return { params: i2.groups, query: S(r2) };
    }
    return false;
  }
  compile(t3) {
    return this.parameterSegments.length ? this.template.replace(/{([^}?]+)(\??)}/g, (e2, o2, n2) => {
      var r2, i2;
      if (!n2 && [null, void 0].includes(t3[o2])) throw new Error(`Ziggy error: '${o2}' parameter is required for route '${this.name}'.`);
      if (this.wheres[o2] && !new RegExp(`^${n2 ? `(${this.wheres[o2]})?` : this.wheres[o2]}$`).test(null != (i2 = t3[o2]) ? i2 : "")) throw new Error(`Ziggy error: '${o2}' parameter '${t3[o2]}' does not match required format '${this.wheres[o2]}' for route '${this.name}'.`);
      return encodeURI(null != (r2 = t3[o2]) ? r2 : "").replace(/%7C/g, "|").replace(/%25/g, "%").replace(/\$/g, "%24");
    }).replace(this.config.absolute ? /(\.[^/]+?)(\/\/)/ : /(^)(\/\/)/, "$1/").replace(/\/+$/, "") : this.template;
  }
}
class A extends String {
  constructor(e2, o2, n2 = true, r2) {
    if (super(), this.t = null != r2 ? r2 : "undefined" != typeof Ziggy ? Ziggy : null == globalThis ? void 0 : globalThis.Ziggy, !this.t && "undefined" != typeof document && document.getElementById("ziggy-routes-json") && (globalThis.Ziggy = JSON.parse(document.getElementById("ziggy-routes-json").textContent), this.t = globalThis.Ziggy), this.t = t({}, this.t, { absolute: n2 }), e2) {
      if (!this.t.routes[e2]) throw new Error(`Ziggy error: route '${e2}' is not in the route list.`);
      this.i = new I(e2, this.t.routes[e2], this.t), this.u = this.l(o2);
    }
  }
  toString() {
    const e2 = Object.keys(this.u).filter((t3) => !this.i.parameterSegments.some(({ name: e3 }) => e3 === t3)).filter((t3) => "_query" !== t3).reduce((e3, o2) => t({}, e3, { [o2]: this.u[o2] }), {});
    return this.i.compile(this.u) + function(t3, e3) {
      let o2 = t3;
      const i2 = function(t4) {
        if (!t4) return g;
        if (void 0 !== t4.allowEmptyArrays && "boolean" != typeof t4.allowEmptyArrays) throw new TypeError("`allowEmptyArrays` option can only be `true` or `false`, when provided");
        if (void 0 !== t4.encodeDotInKeys && "boolean" != typeof t4.encodeDotInKeys) throw new TypeError("`encodeDotInKeys` option can only be `true` or `false`, when provided");
        if (null != t4.encoder && "function" != typeof t4.encoder) throw new TypeError("Encoder has to be a function.");
        const e4 = t4.charset || g.charset;
        if (void 0 !== t4.charset && "utf-8" !== t4.charset && "iso-8859-1" !== t4.charset) throw new TypeError("The charset option must be either utf-8, iso-8859-1, or undefined");
        let o3 = r;
        if (void 0 !== t4.format) {
          if (!p.call(n, t4.format)) throw new TypeError("Unknown format option provided.");
          o3 = t4.format;
        }
        const i3 = n[o3];
        let s3, u3 = g.filter;
        if (("function" == typeof t4.filter || d(t4.filter)) && (u3 = t4.filter), s3 = t4.arrayFormat in y ? t4.arrayFormat : "indices" in t4 ? t4.indices ? "indices" : "repeat" : g.arrayFormat, "commaRoundTrip" in t4 && "boolean" != typeof t4.commaRoundTrip) throw new TypeError("`commaRoundTrip` must be a boolean, or absent");
        return { addQueryPrefix: "boolean" == typeof t4.addQueryPrefix ? t4.addQueryPrefix : g.addQueryPrefix, allowDots: void 0 === t4.allowDots ? true === t4.encodeDotInKeys || g.allowDots : !!t4.allowDots, allowEmptyArrays: "boolean" == typeof t4.allowEmptyArrays ? !!t4.allowEmptyArrays : g.allowEmptyArrays, arrayFormat: s3, charset: e4, charsetSentinel: "boolean" == typeof t4.charsetSentinel ? t4.charsetSentinel : g.charsetSentinel, commaRoundTrip: t4.commaRoundTrip, delimiter: void 0 === t4.delimiter ? g.delimiter : t4.delimiter, encode: "boolean" == typeof t4.encode ? t4.encode : g.encode, encodeDotInKeys: "boolean" == typeof t4.encodeDotInKeys ? t4.encodeDotInKeys : g.encodeDotInKeys, encoder: "function" == typeof t4.encoder ? t4.encoder : g.encoder, encodeValuesOnly: "boolean" == typeof t4.encodeValuesOnly ? t4.encodeValuesOnly : g.encodeValuesOnly, filter: u3, format: o3, formatter: i3, serializeDate: "function" == typeof t4.serializeDate ? t4.serializeDate : g.serializeDate, skipNulls: "boolean" == typeof t4.skipNulls ? t4.skipNulls : g.skipNulls, sort: "function" == typeof t4.sort ? t4.sort : null, strictNullHandling: "boolean" == typeof t4.strictNullHandling ? t4.strictNullHandling : g.strictNullHandling };
      }(e3);
      let s2, u2;
      "function" == typeof i2.filter ? (u2 = i2.filter, o2 = u2("", o2)) : d(i2.filter) && (u2 = i2.filter, s2 = u2);
      const l2 = [];
      if ("object" != typeof o2 || null === o2) return "";
      const c2 = y[i2.arrayFormat], a2 = "comma" === c2 && i2.commaRoundTrip;
      s2 || (s2 = Object.keys(o2)), i2.sort && s2.sort(i2.sort);
      const f2 = /* @__PURE__ */ new WeakMap();
      for (let t4 = 0; t4 < s2.length; ++t4) {
        const e4 = s2[t4];
        i2.skipNulls && null === o2[e4] || b(l2, v(o2[e4], e4, c2, a2, i2.allowEmptyArrays, i2.strictNullHandling, i2.skipNulls, i2.encodeDotInKeys, i2.encode ? i2.encoder : null, i2.filter, i2.sort, i2.allowDots, i2.serializeDate, i2.format, i2.formatter, i2.encodeValuesOnly, i2.charset, f2));
      }
      const h2 = l2.join(i2.delimiter);
      let m2 = true === i2.addQueryPrefix ? "?" : "";
      return i2.charsetSentinel && (m2 += "iso-8859-1" === i2.charset ? "utf8=%26%2310003%3B&" : "utf8=%E2%9C%93&"), h2.length > 0 ? m2 + h2 : "";
    }(t({}, e2, this.u._query), { addQueryPrefix: true, arrayFormat: "indices", encodeValuesOnly: true, skipNulls: true, encoder: (t3, e3) => "boolean" == typeof t3 ? Number(t3) : e3(t3) });
  }
  p(e2) {
    e2 ? this.t.absolute && e2.startsWith("/") && (e2 = this.h().host + e2) : e2 = this.m();
    let o2 = {};
    const [n2, r2] = Object.entries(this.t.routes).find(([t3, n3]) => o2 = new I(t3, n3, this.t).matchesUrl(e2)) || [void 0, void 0];
    return t({ name: n2 }, o2, { route: r2 });
  }
  m() {
    const { host: t3, pathname: e2, search: o2 } = this.h();
    return (this.t.absolute ? t3 + e2 : e2.replace(this.t.url.replace(/^\w*:\/\/[^/]+/, ""), "").replace(/^\/+/, "/")) + o2;
  }
  current(e2, o2) {
    const { name: n2, params: r2, query: i2, route: s2 } = this.p();
    if (!e2) return n2;
    const u2 = new RegExp(`^${e2.replace(/\./g, "\\.").replace(/\*/g, ".*")}$`).test(n2);
    if ([null, void 0].includes(o2) || !u2) return u2;
    const l2 = new I(n2, s2, this.t);
    o2 = this.l(o2, l2);
    const c2 = t({}, r2, i2);
    if (Object.values(o2).every((t3) => !t3) && !Object.values(c2).some((t3) => void 0 !== t3)) return true;
    const a2 = (t3, e3) => Object.entries(t3).every(([t4, o3]) => Array.isArray(o3) && Array.isArray(e3[t4]) ? o3.every((o4) => e3[t4].includes(o4) || e3[t4].includes(decodeURIComponent(o4))) : "object" == typeof o3 && "object" == typeof e3[t4] && null !== o3 && null !== e3[t4] ? a2(o3, e3[t4]) : e3[t4] == o3 || e3[t4] == decodeURIComponent(o3));
    return a2(o2, c2);
  }
  h() {
    var t3, e2, o2, n2, r2, i2;
    const { host: s2 = "", pathname: u2 = "", search: l2 = "" } = "undefined" != typeof window ? window.location : {};
    return { host: null != (t3 = null == (e2 = this.t.location) ? void 0 : e2.host) ? t3 : s2, pathname: null != (o2 = null == (n2 = this.t.location) ? void 0 : n2.pathname) ? o2 : u2, search: null != (r2 = null == (i2 = this.t.location) ? void 0 : i2.search) ? r2 : l2 };
  }
  get params() {
    const { params: e2, query: o2 } = this.p();
    return t({}, e2, o2);
  }
  get routeParams() {
    return this.p().params;
  }
  get queryParams() {
    return this.p().query;
  }
  has(t3) {
    return this.t.routes.hasOwnProperty(t3);
  }
  l(e2 = {}, o2 = this.i) {
    null != e2 || (e2 = {}), e2 = ["string", "number"].includes(typeof e2) ? [e2] : e2;
    const n2 = o2.parameterSegments.filter(({ name: t3 }) => !this.t.defaults[t3]);
    return Array.isArray(e2) ? e2 = e2.reduce((e3, o3, r2) => t({}, e3, n2[r2] ? { [n2[r2].name]: o3 } : "object" == typeof o3 ? o3 : { [o3]: "" }), {}) : 1 !== n2.length || e2[n2[0].name] || !e2.hasOwnProperty(Object.values(o2.bindings)[0]) && !e2.hasOwnProperty("id") || (e2 = { [n2[0].name]: e2 }), t({}, this.v(o2), this.j(e2, o2));
  }
  v(e2) {
    return e2.parameterSegments.filter(({ name: t3 }) => this.t.defaults[t3]).reduce((e3, { name: o2 }, n2) => t({}, e3, { [o2]: this.t.defaults[o2] }), {});
  }
  j(e2, { bindings: o2, parameterSegments: n2 }) {
    return Object.entries(e2).reduce((e3, [r2, i2]) => {
      if (!i2 || "object" != typeof i2 || Array.isArray(i2) || !n2.some(({ name: t3 }) => t3 === r2)) return t({}, e3, { [r2]: i2 });
      if (!i2.hasOwnProperty(o2[r2])) {
        if (!i2.hasOwnProperty("id")) throw new Error(`Ziggy error: object passed as '${r2}' parameter is missing route model binding key '${o2[r2]}'.`);
        o2[r2] = "id";
      }
      return t({}, e3, { [r2]: i2[o2[r2]] });
    }, {});
  }
  valueOf() {
    return this.toString();
  }
}
function D(t3, e2, o2, n2) {
  const r2 = new A(t3, e2, o2, n2);
  return t3 ? r2.toString() : r2;
}
const _ = { install(t3, e2) {
  const o2 = (t4, o3, n2, r2 = e2) => D(t4, o3, n2, r2);
  parseInt(t3.version) > 2 ? (t3.config.globalProperties.route = o2, t3.provide("route", o2)) : t3.mixin({ methods: { route: o2 } });
} };
const Ziggy$1 = { "url": "http://localhost", "port": null, "defaults": {}, "routes": { "filament.exports.download": { "uri": "filament/exports/{export}/download", "methods": ["GET", "HEAD"], "parameters": ["export"], "bindings": { "export": "id" } }, "filament.imports.failed-rows.download": { "uri": "filament/imports/{import}/failed-rows/download", "methods": ["GET", "HEAD"], "parameters": ["import"], "bindings": { "import": "id" } }, "filament.admin.auth.login": { "uri": "admin/login", "methods": ["GET", "HEAD"] }, "filament.admin.auth.logout": { "uri": "admin/logout", "methods": ["POST"] }, "filament.admin.pages.dashboard": { "uri": "admin", "methods": ["GET", "HEAD"] }, "admin.file-manager.index": { "uri": "admin/file-manager", "methods": ["GET", "HEAD"] }, "filament.admin.pages.landing-page": { "uri": "admin/landing-page", "methods": ["GET", "HEAD"] }, "filament.admin.pages.log-viewer": { "uri": "admin/log-viewer", "methods": ["GET", "HEAD"] }, "filament.admin.pages.manage-dispute": { "uri": "admin/manage-dispute", "methods": ["GET", "HEAD"] }, "filament.admin.pages.static-pages": { "uri": "admin/static-pages", "methods": ["GET", "HEAD"] }, "filament.admin.pages.user-media-gallery": { "uri": "admin/user-media-gallery", "methods": ["GET", "HEAD"] }, "filament.admin.resources.accountings.index": { "uri": "admin/accountings", "methods": ["GET", "HEAD"] }, "filament.admin.resources.categories.index": { "uri": "admin/categories", "methods": ["GET", "HEAD"] }, "filament.admin.resources.categories.create": { "uri": "admin/categories/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.categories.edit": { "uri": "admin/categories/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.commission-configs.index": { "uri": "admin/commission-configs", "methods": ["GET", "HEAD"] }, "filament.admin.resources.commission-configs.edit": { "uri": "admin/commission-configs/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.company-bank-accounts.index": { "uri": "admin/company-bank-accounts", "methods": ["GET", "HEAD"] }, "filament.admin.resources.company-bank-accounts.create": { "uri": "admin/company-bank-accounts/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.company-bank-accounts.edit": { "uri": "admin/company-bank-accounts/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.countries.index": { "uri": "admin/countries", "methods": ["GET", "HEAD"] }, "filament.admin.resources.countries.create": { "uri": "admin/countries/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.countries.edit": { "uri": "admin/countries/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.discount-codes.index": { "uri": "admin/discount-codes", "methods": ["GET", "HEAD"] }, "filament.admin.resources.discount-codes.create": { "uri": "admin/discount-codes/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.discount-codes.edit": { "uri": "admin/discount-codes/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.discount-code-usages.index": { "uri": "admin/discount-code-usages", "methods": ["GET", "HEAD"] }, "filament.admin.resources.discount-code-usages.create": { "uri": "admin/discount-code-usages/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.discount-code-usages.edit": { "uri": "admin/discount-code-usages/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.dispute-messages.index": { "uri": "admin/dispute-messages", "methods": ["GET", "HEAD"] }, "filament.admin.resources.dispute-messages.create": { "uri": "admin/dispute-messages/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.dispute-messages.edit": { "uri": "admin/dispute-messages/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.disputes.index": { "uri": "admin/disputes", "methods": ["GET", "HEAD"] }, "filament.admin.resources.disputes.create": { "uri": "admin/disputes/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.disputes.edit": { "uri": "admin/disputes/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.fee-deduction-configs.index": { "uri": "admin/fee-deduction-configs", "methods": ["GET", "HEAD"] }, "filament.admin.resources.fee-deduction-configs.edit": { "uri": "admin/fee-deduction-configs/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.financial-settings.index": { "uri": "admin/financial-settings", "methods": ["GET", "HEAD"] }, "filament.admin.resources.financial-settings.create": { "uri": "admin/financial-settings/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.financial-settings.edit": { "uri": "admin/financial-settings/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.geo-blocking-settings.index": { "uri": "admin/geo-blocking-settings", "methods": ["GET", "HEAD"] }, "filament.admin.resources.geo-blocking-settings.edit": { "uri": "admin/geo-blocking-settings/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.invitations.index": { "uri": "admin/invitations", "methods": ["GET", "HEAD"] }, "filament.admin.resources.languages.index": { "uri": "admin/languages", "methods": ["GET", "HEAD"] }, "filament.admin.resources.languages.create": { "uri": "admin/languages/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.languages.edit": { "uri": "admin/languages/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.project-settings.index": { "uri": "admin/project-settings", "methods": ["GET", "HEAD"] }, "filament.admin.resources.project-settings.create": { "uri": "admin/project-settings/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.project-settings.edit": { "uri": "admin/project-settings/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.review-subjects.index": { "uri": "admin/review-subjects", "methods": ["GET", "HEAD"] }, "filament.admin.resources.review-subjects.create": { "uri": "admin/review-subjects/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.review-subjects.edit": { "uri": "admin/review-subjects/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.shipping-companies.index": { "uri": "admin/shipping-companies", "methods": ["GET", "HEAD"] }, "filament.admin.resources.shipping-companies.create": { "uri": "admin/shipping-companies/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.shipping-companies.edit": { "uri": "admin/shipping-companies/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.support-tickets.index": { "uri": "admin/support-tickets", "methods": ["GET", "HEAD"] }, "filament.admin.resources.support-tickets.create": { "uri": "admin/support-tickets/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.support-tickets.view": { "uri": "admin/support-tickets/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.support-tickets.edit": { "uri": "admin/support-tickets/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transaction-histories.index": { "uri": "admin/transaction-histories", "methods": ["GET", "HEAD"] }, "filament.admin.resources.transaction-histories.create": { "uri": "admin/transaction-histories/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.transaction-histories.view": { "uri": "admin/transaction-histories/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transaction-histories.edit": { "uri": "admin/transaction-histories/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transaction-invoices.index": { "uri": "admin/transaction-invoices", "methods": ["GET", "HEAD"] }, "filament.admin.resources.transaction-invoices.create": { "uri": "admin/transaction-invoices/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.transaction-invoices.edit": { "uri": "admin/transaction-invoices/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transaction-invoices.view": { "uri": "admin/transaction-invoices/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transactions.index": { "uri": "admin/transactions", "methods": ["GET", "HEAD"] }, "filament.admin.resources.transactions.view": { "uri": "admin/transactions/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.transactions.edit": { "uri": "admin/transactions/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.translations.index": { "uri": "admin/translations", "methods": ["GET", "HEAD"] }, "filament.admin.resources.translations.edit": { "uri": "admin/translations/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.user-feedbacks.index": { "uri": "admin/user-feedbacks", "methods": ["GET", "HEAD"] }, "filament.admin.resources.user-feedbacks.create": { "uri": "admin/user-feedbacks/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.user-feedbacks.edit": { "uri": "admin/user-feedbacks/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.users.index": { "uri": "admin/users", "methods": ["GET", "HEAD"] }, "filament.admin.resources.users.create": { "uri": "admin/users/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.users.view": { "uri": "admin/users/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.users.edit": { "uri": "admin/users/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.user-verifications.index": { "uri": "admin/user-verifications", "methods": ["GET", "HEAD"] }, "filament.admin.resources.user-verifications.view": { "uri": "admin/user-verifications/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.verification-configs.index": { "uri": "admin/verification-configs", "methods": ["GET", "HEAD"] }, "filament.admin.resources.verification-configs.create": { "uri": "admin/verification-configs/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.verification-configs.edit": { "uri": "admin/verification-configs/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.verification-configs.view": { "uri": "admin/verification-configs/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.wallet-invoices.index": { "uri": "admin/wallet-invoices", "methods": ["GET", "HEAD"] }, "filament.admin.resources.wallet-invoices.create": { "uri": "admin/wallet-invoices/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.wallet-invoices.edit": { "uri": "admin/wallet-invoices/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.wallet-invoices.view": { "uri": "admin/wallet-invoices/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.wallet-withdrawals.index": { "uri": "admin/wallet-withdrawals", "methods": ["GET", "HEAD"] }, "filament.admin.resources.wallet-withdrawals.view": { "uri": "admin/wallet-withdrawals/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.shield.roles.index": { "uri": "admin/shield/roles", "methods": ["GET", "HEAD"] }, "filament.admin.resources.shield.roles.create": { "uri": "admin/shield/roles/create", "methods": ["GET", "HEAD"] }, "filament.admin.resources.shield.roles.view": { "uri": "admin/shield/roles/{record}", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "filament.admin.resources.shield.roles.edit": { "uri": "admin/shield/roles/{record}/edit", "methods": ["GET", "HEAD"], "parameters": ["record"] }, "boost.browser-logs": { "uri": "_boost/browser-logs", "methods": ["POST"] }, "sanctum.csrf-cookie": { "uri": "sanctum/csrf-cookie", "methods": ["GET", "HEAD"] }, "livewire.update": { "uri": "livewire/update", "methods": ["POST"] }, "livewire.upload-file": { "uri": "livewire/upload-file", "methods": ["POST"] }, "livewire.preview-file": { "uri": "livewire/preview-file/{filename}", "methods": ["GET", "HEAD"], "parameters": ["filename"] }, "page": { "uri": "page/{slug}", "methods": ["GET", "HEAD"], "parameters": ["slug"] }, "pages.index": { "uri": "pages/index", "methods": ["GET", "HEAD"] }, "terms.show": { "uri": "terms/accept", "methods": ["GET", "HEAD"] }, "terms.accept": { "uri": "terms/accept", "methods": ["POST"] }, "csrf.token": { "uri": "csrf-token", "methods": ["GET", "HEAD"] }, "dashboard": { "uri": "dashboard", "methods": ["GET", "HEAD"] }, "wallet.index": { "uri": "wallet", "methods": ["GET", "HEAD"] }, "wallet.deposit": { "uri": "wallet/deposit", "methods": ["GET", "HEAD"] }, "wallet.deposit.process": { "uri": "wallet/deposit", "methods": ["POST"] }, "wallet.deposit.invoice": { "uri": "wallet/deposit/invoice", "methods": ["POST"] }, "wallet.deposit.everypay": { "uri": "wallet/deposit/everypay", "methods": ["POST"] }, "wallet.deposit.everypay.callback": { "uri": "wallet/deposit/everypay/callback", "methods": ["GET", "HEAD"] }, "wallet.deposit.everypay.success": { "uri": "wallet/deposit/everypay/success/{payment_reference}", "methods": ["GET", "HEAD"], "parameters": ["payment_reference"] }, "wallet.withdraw": { "uri": "wallet/withdraw", "methods": ["GET", "HEAD"] }, "wallet.withdraw.preview": { "uri": "wallet/withdraw/preview", "methods": ["GET", "HEAD"] }, "wallet.withdraw.process": { "uri": "wallet/withdraw/process", "methods": ["POST"] }, "wallet.withdraw.success": { "uri": "wallet/withdraw/success", "methods": ["POST"] }, "transaction.index": { "uri": "transaction", "methods": ["GET", "HEAD"] }, "transaction.create": { "uri": "transaction/create", "methods": ["GET", "HEAD"] }, "transaction.store": { "uri": "transaction", "methods": ["POST"] }, "transaction.success": { "uri": "transaction/success", "methods": ["GET", "HEAD"] }, "transaction.show": { "uri": "transaction/{referenceCode}", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transaction.payment": { "uri": "transaction/{referenceCode}/payment", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transaction.pay": { "uri": "transaction/{referenceCode}/pay", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.pay.invoice": { "uri": "transaction/{referenceCode}/pay/invoice", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.pay.online-banking": { "uri": "transaction/pay/online-banking", "methods": ["POST"] }, "transaction.pay.online-banking.callback": { "uri": "transaction/pay/online-banking/callback", "methods": ["POST"] }, "transaction.payment.everypay.callback": { "uri": "transaction/payment/everypay/callback", "methods": ["GET", "HEAD"] }, "transaction.receipt.download": { "uri": "transaction/receipt/{receiptNumber}/download", "methods": ["GET", "HEAD"], "parameters": ["receiptNumber"] }, "transaction.invoice.download": { "uri": "transaction/invoice/{invoiceNumber}/download", "methods": ["GET", "HEAD"], "parameters": ["invoiceNumber"] }, "transaction.payment.success.show": { "uri": "transaction/payment/success", "methods": ["GET", "HEAD"] }, "transaction.payment.success": { "uri": "transaction/payment/success", "methods": ["POST"] }, "transaction.confirm": { "uri": "transaction/{referenceCode}/confirm", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.refuse": { "uri": "transaction/{referenceCode}/refuse", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.cancel": { "uri": "transaction/{referenceCode}/cancel", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.close": { "uri": "transaction/{referenceCode}/close", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.report": { "uri": "transaction/{referenceCode}/report", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.api.recent-users": { "uri": "transaction/api/recent-users", "methods": ["GET", "HEAD"] }, "transaction.api.addresses": { "uri": "transaction/api/addresses/{role}/{partiesId}", "methods": ["GET", "HEAD"], "parameters": ["role", "partiesId"] }, "transaction.api.shipping-providers": { "uri": "transaction/api/shipping-providers", "methods": ["GET", "HEAD"] }, "chat.index": { "uri": "chat", "methods": ["GET", "HEAD"] }, "chat.show": { "uri": "chat/{transactionId}", "methods": ["GET", "HEAD"], "parameters": ["transactionId"] }, "chat.send": { "uri": "chat/{transactionId}/message", "methods": ["POST"], "parameters": ["transactionId"] }, "chat.send.files": { "uri": "chat/{transactionId}/files", "methods": ["POST"], "parameters": ["transactionId"] }, "chat.files.get": { "uri": "api/chat-files/{filePath}", "methods": ["GET", "HEAD"], "wheres": { "filePath": ".*" }, "parameters": ["filePath"] }, "chat.files.image": { "uri": "api/chat-files-image/{filePath}", "methods": ["GET", "HEAD"], "wheres": { "filePath": ".*" }, "parameters": ["filePath"] }, "shipping.receipts.get": { "uri": "api/shipping-receipts/{filePath}", "methods": ["GET", "HEAD"], "wheres": { "filePath": ".*" }, "parameters": ["filePath"] }, "chat.transaction": { "uri": "chat/transaction/{referenceCode}", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transaction.edit": { "uri": "transaction/{referenceCode}/edit", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transaction.update": { "uri": "transaction/{referenceCode}", "methods": ["PUT"], "parameters": ["referenceCode"] }, "transaction.replicate": { "uri": "transaction/{referenceCode}/replicate", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transaction.files.get": { "uri": "api/transaction-files/{filePath}", "methods": ["GET", "HEAD"], "parameters": ["filePath"] }, "admin.transaction.files.get": { "uri": "admin/transaction-files/{filePath}", "methods": ["GET", "HEAD"], "parameters": ["filePath"] }, "admin.shipping.receipts.get": { "uri": "admin/shipping-receipts/{filePath}", "methods": ["GET", "HEAD"], "parameters": ["filePath"] }, "admin.disputes.manage-chat": { "uri": "admin/disputes/{disputeId}/manage-chat", "methods": ["GET", "HEAD"], "parameters": ["disputeId"] }, "admin.transactions.manage-chat": { "uri": "admin/transactions/{transactionId}/manage-chat", "methods": ["GET", "HEAD"], "parameters": ["transactionId"] }, "dispute.open": { "uri": "transaction/{referenceCode}/dispute/open", "methods": ["POST"], "parameters": ["referenceCode"] }, "dispute.cancel": { "uri": "transaction/{transactionId}/dispute/cancel", "methods": ["POST"], "parameters": ["transactionId"] }, "dispute.show": { "uri": "dispute/{transactionId}", "methods": ["GET", "HEAD"], "parameters": ["transactionId"] }, "dispute.send": { "uri": "dispute/{transactionId}/message", "methods": ["POST"], "parameters": ["transactionId"] }, "dispute.send.files": { "uri": "dispute/{transactionId}/files", "methods": ["POST"], "parameters": ["transactionId"] }, "dispute.messages": { "uri": "api/dispute/{transactionId}/messages", "methods": ["GET", "HEAD"], "parameters": ["transactionId"] }, "dispute.templates": { "uri": "api/transaction/{referenceCode}/dispute-messages", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "profile.index": { "uri": "profile", "methods": ["GET", "HEAD"] }, "profile.personal-information": { "uri": "profile/personal-information", "methods": ["GET", "HEAD"] }, "profile.update-personal-info": { "uri": "profile/personal-information", "methods": ["POST"] }, "profile.switch-user-type": { "uri": "profile/switch-user-type", "methods": ["POST"] }, "profile.update-profile-image": { "uri": "profile/profile-image", "methods": ["POST"] }, "profile.level": { "uri": "profile/level", "methods": ["GET", "HEAD"] }, "profile.verification": { "uri": "profile/verification", "methods": ["GET", "HEAD"] }, "profile.address": { "uri": "profile/address", "methods": ["GET", "HEAD"] }, "profile.address.store": { "uri": "profile/address", "methods": ["POST"] }, "profile.address.detail": { "uri": "profile/address/{id}", "methods": ["GET", "HEAD"], "parameters": ["id"] }, "profile.bank": { "uri": "profile/bank", "methods": ["GET", "HEAD"] }, "api.bank-accounts.index": { "uri": "api/bank-accounts", "methods": ["GET", "HEAD"] }, "api.bank-accounts.store": { "uri": "api/bank-accounts", "methods": ["POST"] }, "api.bank-accounts.destroy": { "uri": "api/bank-accounts/{bankAccount}", "methods": ["DELETE"], "parameters": ["bankAccount"], "bindings": { "bankAccount": "id" } }, "api.addresses.index": { "uri": "api/addresses", "methods": ["GET", "HEAD"] }, "api.verification-address.store": { "uri": "api/verification-address", "methods": ["POST"] }, "api.verification-address.show": { "uri": "api/verification-address", "methods": ["GET", "HEAD"] }, "profile.passport-verification": { "uri": "profile/passport-verification", "methods": ["GET", "HEAD"] }, "profile.national-id-verification": { "uri": "profile/national-id-verification", "methods": ["GET", "HEAD"] }, "profile.driver-license-verification": { "uri": "profile/driver-license-verification", "methods": ["GET", "HEAD"] }, "profile.settings": { "uri": "profile/settings", "methods": ["GET", "HEAD"] }, "api.discount-codes.validate": { "uri": "api/discount-codes/validate", "methods": ["POST"] }, "api.discount-codes.history": { "uri": "api/discount-codes/history", "methods": ["GET", "HEAD"] }, "api.discount-codes.active": { "uri": "api/discount-codes/active", "methods": ["GET", "HEAD"] }, "api.discount-codes.my-codes": { "uri": "api/discount-codes/my-codes", "methods": ["GET", "HEAD"] }, "api.discount-codes.code-usages": { "uri": "api/discount-codes/{codeId}/usages", "methods": ["GET", "HEAD"], "parameters": ["codeId"] }, "profile.security": { "uri": "profile/security", "methods": ["GET", "HEAD"] }, "profile.devices": { "uri": "profile/devices", "methods": ["GET", "HEAD"] }, "profile.update-language": { "uri": "profile/update-language", "methods": ["POST"] }, "profile.devices.terminate": { "uri": "profile/devices/{deviceId}/terminate", "methods": ["POST"], "parameters": ["deviceId"] }, "profile.discount-codes": { "uri": "profile/discount-codes", "methods": ["GET", "HEAD"] }, "profile.delete-account": { "uri": "profile/delete-account", "methods": ["GET", "HEAD"] }, "profile.delete-account.check-status": { "uri": "profile/delete-account/check-status", "methods": ["POST"] }, "profile.delete-account.send-code": { "uri": "profile/delete-account/send-code", "methods": ["POST"] }, "profile.delete-account.submit": { "uri": "profile/delete-account/submit", "methods": ["POST"] }, "profile.delete-account.cancel": { "uri": "profile/delete-account/cancel", "methods": ["POST"] }, "toast.demo": { "uri": "toast-demo", "methods": ["GET", "HEAD"] }, "temp.everypay.success": { "uri": "temp-everypay-success", "methods": ["GET", "HEAD"] }, "user.level": { "uri": "user-level", "methods": ["GET", "HEAD"] }, "verification.phone": { "uri": "verification/phone", "methods": ["POST"] }, "verification.phone.send-code": { "uri": "verification/phone/send-code", "methods": ["POST"] }, "verification.phone.verify": { "uri": "verification/phone/verify", "methods": ["POST"] }, "verification.address": { "uri": "verification/address", "methods": ["POST"] }, "verification.passport": { "uri": "verification/passport", "methods": ["POST"] }, "verification.national-id": { "uri": "verification/national-id", "methods": ["POST"] }, "verification.driver-license": { "uri": "verification/driver-license", "methods": ["POST"] }, "verification.status": { "uri": "verification/status", "methods": ["GET", "HEAD"] }, "profile.security.password": { "uri": "profile/security/password", "methods": ["GET", "HEAD"] }, "profile.security.pin-code": { "uri": "profile/security/pin-code", "methods": ["GET", "HEAD"] }, "profile.security.forgot-pin": { "uri": "profile/security/forgot-pin", "methods": ["GET", "HEAD"] }, "profile.security.update-password": { "uri": "profile/security/update-password", "methods": ["POST"] }, "profile.security.enable-2fa": { "uri": "profile/security/enable-2fa", "methods": ["POST"] }, "profile.security.verify-2fa": { "uri": "profile/security/verify-2fa", "methods": ["POST"] }, "profile.security.disable-2fa": { "uri": "profile/security/disable-2fa", "methods": ["POST"] }, "profile.security.set-pin": { "uri": "profile/security/set-pin", "methods": ["POST"] }, "profile.security.validate-pin": { "uri": "profile/security/validate-pin", "methods": ["POST"] }, "profile.security.forgot-pin-ticket": { "uri": "profile/security/forgot-pin-ticket", "methods": ["POST"] }, "support.index": { "uri": "support", "methods": ["GET", "HEAD"] }, "support.create": { "uri": "support/create", "methods": ["GET", "HEAD"] }, "support.store": { "uri": "support", "methods": ["POST"] }, "support.show": { "uri": "support/{ticket}", "methods": ["GET", "HEAD"], "parameters": ["ticket"], "bindings": { "ticket": "id" } }, "support.update": { "uri": "support/{ticket}", "methods": ["PUT"], "parameters": ["ticket"], "bindings": { "ticket": "id" } }, "support.reply": { "uri": "support/{ticket}/reply", "methods": ["POST"], "parameters": ["ticket"], "bindings": { "ticket": "id" } }, "notifications.index": { "uri": "notifications", "methods": ["GET", "HEAD"] }, "api.notifications.index": { "uri": "api/notifications", "methods": ["GET", "HEAD"] }, "api.notifications.mark-read": { "uri": "api/notifications/mark-read", "methods": ["POST"] }, "api.notifications.mark-all-read": { "uri": "api/notifications/mark-all-read", "methods": ["POST"] }, "api.notifications.action": { "uri": "api/notifications/action", "methods": ["POST"] }, "api.notifications.transaction-details": { "uri": "api/notifications/transaction-details", "methods": ["GET", "HEAD"] }, "api.notifications.unread-count": { "uri": "api/notifications/unread-count", "methods": ["GET", "HEAD"] }, "transaction.ship": { "uri": "transaction/{referenceCode}/ship", "methods": ["POST"], "parameters": ["referenceCode"] }, "transaction.confirm-delivery": { "uri": "transaction/{referenceCode}/confirm-delivery", "methods": ["POST"], "parameters": ["referenceCode"] }, "profile.invite": { "uri": "profile/invite", "methods": ["POST"] }, "invitation.accept": { "uri": "invite/{token}", "methods": ["GET", "HEAD"], "parameters": ["token"] }, "admin.verification-files": { "uri": "verification-files/{filename}", "methods": ["GET", "HEAD"], "wheres": { "filename": ".*" }, "parameters": ["filename"] }, "admin.verification-files.download-all": { "uri": "admin/verification-files/download-all", "methods": ["GET", "HEAD"] }, "admin.file-manager.contents": { "uri": "admin/file-manager/contents", "methods": ["GET", "HEAD"] }, "admin.file-manager.create-directory": { "uri": "admin/file-manager/directory", "methods": ["POST"] }, "admin.file-manager.upload": { "uri": "admin/file-manager/upload", "methods": ["POST"] }, "admin.file-manager.delete": { "uri": "admin/file-manager/delete", "methods": ["DELETE"] }, "admin.file-manager.rename": { "uri": "admin/file-manager/rename", "methods": ["PUT"] }, "admin.file-manager.download": { "uri": "admin/file-manager/download", "methods": ["GET", "HEAD"] }, "admin.file-manager.preview": { "uri": "admin/file-manager/preview", "methods": ["GET", "HEAD"] }, "admin.file-manager.stats": { "uri": "admin/file-manager/stats", "methods": ["GET", "HEAD"] }, "admin.files": { "uri": "admin/files", "methods": ["GET", "HEAD"] }, "admin.files.serve": { "uri": "admin-files/{filename}", "methods": ["GET", "HEAD"], "wheres": { "filename": ".*" }, "parameters": ["filename"] }, "admin.files.preview": { "uri": "admin/files/preview", "methods": ["GET", "HEAD"] }, "landing.transaction.store": { "uri": "landing/transaction/create", "methods": ["GET", "HEAD"] }, "contactus.message.send": { "uri": "contactus-message/send", "methods": ["POST"] }, "register": { "uri": "register", "methods": ["GET", "HEAD"] }, "signup": { "uri": "signup", "methods": ["GET", "HEAD"] }, "signup.store": { "uri": "signup", "methods": ["POST"] }, "signup.verify": { "uri": "signup/verify/{token}", "methods": ["GET", "HEAD"], "parameters": ["token"] }, "signup.complete": { "uri": "signup/complete", "methods": ["POST"] }, "login": { "uri": "login", "methods": ["GET", "HEAD"] }, "login.2fa": { "uri": "login/2fa", "methods": ["GET", "HEAD"] }, "login.2fa.verify": { "uri": "login/2fa", "methods": ["POST"] }, "password.request": { "uri": "forgot-password", "methods": ["GET", "HEAD"] }, "password.email": { "uri": "forgot-password", "methods": ["POST"] }, "password.reset": { "uri": "reset-password/{token}", "methods": ["GET", "HEAD"], "parameters": ["token"] }, "password.store": { "uri": "reset-password", "methods": ["POST"] }, "auth.google": { "uri": "auth/google", "methods": ["GET", "HEAD"] }, "auth.google.callback": { "uri": "auth/google/callback", "methods": ["GET", "HEAD"] }, "auth.facebook": { "uri": "auth/facebook/redirect", "methods": ["GET", "HEAD"] }, "auth.facebook.callback": { "uri": "auth/facebook/callback", "methods": ["GET", "HEAD"] }, "email.verify": { "uri": "email/verify/{id}/{hash}", "methods": ["GET", "HEAD"], "parameters": ["id", "hash"] }, "verification.notice": { "uri": "verify-email", "methods": ["GET", "HEAD"] }, "verification.verify": { "uri": "verify-email/{id}/{hash}", "methods": ["GET", "HEAD"], "parameters": ["id", "hash"] }, "verification.send": { "uri": "email/verification-notification", "methods": ["POST"] }, "password.confirm": { "uri": "confirm-password", "methods": ["GET", "HEAD"] }, "password.update": { "uri": "password", "methods": ["PUT"] }, "logout": { "uri": "logout", "methods": ["POST"] }, "categories.index": { "uri": "api/categories", "methods": ["GET", "HEAD"] }, "api.translations.get": { "uri": "api/translations/{locale}", "methods": ["GET", "HEAD"], "parameters": ["locale"] }, "api.translations.get.key": { "uri": "api/translations/{locale}/{key}", "methods": ["GET", "HEAD"], "parameters": ["locale", "key"] }, "api.translations.update": { "uri": "api/translations/{locale}/{key}", "methods": ["PUT"], "parameters": ["locale", "key"] }, "api.translations.clear-cache": { "uri": "api/translations/{locale}/cache", "methods": ["DELETE"], "parameters": ["locale"] }, "api.transactions.index": { "uri": "api/transactions", "methods": ["GET", "HEAD"] }, "transactions.recent-users": { "uri": "api/transactions/recent-users", "methods": ["GET", "HEAD"] }, "transactions.address": { "uri": "api/transactions/address/{role}/{partiesId}", "methods": ["GET", "HEAD"], "parameters": ["role", "partiesId"] }, "api.transactions.show": { "uri": "api/transactions/{referenceCode}", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "api.transactions.history": { "uri": "api/transactions/{referenceCode}/history", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "transactions.ship": { "uri": "api/transactions/{referenceCode}/ship", "methods": ["POST"], "parameters": ["referenceCode"] }, "api.transactions.mark-service-completed": { "uri": "api/transactions/{id}/mark-service-completed", "methods": ["POST"], "parameters": ["id"] }, "api.transactions.confirm-service-delivery": { "uri": "api/transactions/{id}/confirm-service-delivery", "methods": ["POST"], "parameters": ["id"] }, "api.transaction-files.download": { "uri": "api/transaction-files/{path}", "methods": ["GET", "HEAD"], "wheres": { "path": ".*" }, "parameters": ["path"] }, "api.chats.index": { "uri": "api/chats", "methods": ["GET", "HEAD"] }, "api.chat.messages": { "uri": "api/chat/{transactionId}/messages", "methods": ["GET", "HEAD"], "parameters": ["transactionId"] }, "api.support.messages": { "uri": "api/support/{ticket}/messages", "methods": ["GET", "HEAD"], "parameters": ["ticket"], "bindings": { "ticket": "id" } }, "api.fcm-token.store": { "uri": "api/user/fcm-token", "methods": ["POST"] }, "api.fcm-token.destroy": { "uri": "api/user/fcm-token", "methods": ["DELETE"] }, "api.review.subjects": { "uri": "api/review-subjects", "methods": ["GET", "HEAD"] }, "api.transactions.can-review": { "uri": "api/transactions/{referenceCode}/can-review", "methods": ["GET", "HEAD"], "parameters": ["referenceCode"] }, "api.transactions.review": { "uri": "api/transactions/{referenceCode}/review", "methods": ["POST"], "parameters": ["referenceCode"] }, "api.user.tour-status": { "uri": "api/user/tour-status/{tourName}", "methods": ["GET", "HEAD"], "parameters": ["tourName"] }, "api.user.tour-completed": { "uri": "api/user/tour-completed", "methods": ["POST"] }, "api.user.tour-reset": { "uri": "api/user/tour-reset", "methods": ["POST"] }, "api.user.tours-reset-all": { "uri": "api/user/tours-reset-all", "methods": ["POST"] }, "api.user.completed-tours": { "uri": "api/user/completed-tours", "methods": ["GET", "HEAD"] }, "api.withdrawal-requirements": { "uri": "api/withdrawal-requirements", "methods": ["GET", "HEAD"] }, "api.user.transaction-limits": { "uri": "api/user/transaction-limits", "methods": ["GET", "HEAD"] }, "api.verification-configs.show": { "uri": "api/verification-configs/{level}", "methods": ["GET", "HEAD"], "parameters": ["level"] }, "api.financial-settings": { "uri": "api/financial-settings", "methods": ["GET", "HEAD"] }, "storage.local": { "uri": "storage/{path}", "methods": ["GET", "HEAD"], "wheres": { "path": ".*" }, "parameters": ["path"] } } };
if (typeof window !== "undefined" && typeof window.Ziggy !== "undefined") {
  Object.assign(Ziggy$1.routes, window.Ziggy.routes);
}
const _export_sfc = (sfc, props) => {
  const target = sfc.__vccOpts || sfc;
  for (const [key, val] of props) {
    target[key] = val;
  }
  return target;
};
const _sfc_main$9 = {
  __name: "Icon",
  __ssrInlineRender: true,
  props: {
    name: {
      type: String,
      required: true
    },
    size: {
      type: String,
      default: "md"
    }
  },
  setup(__props) {
    const sizeClasses = {
      "sm": "text-sm",
      "md": "text-base",
      "lg": "text-lg",
      "xl": "text-xl",
      "2xl": "text-2xl",
      "3xl": "text-3xl",
      "4xl": "text-4xl",
      "5xl": "text-5xl",
      "6xl": "text-6xl"
    };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<i${ssrRenderAttrs(mergeProps({
        class: ["icon-" + __props.name, sizeClasses[__props.size], _ctx.$attrs.class]
      }, _attrs))} data-v-6a188355></i>`);
    };
  }
};
const _sfc_setup$9 = _sfc_main$9.setup;
_sfc_main$9.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Icon.vue");
  return _sfc_setup$9 ? _sfc_setup$9(props, ctx) : void 0;
};
const Icon = /* @__PURE__ */ _export_sfc(_sfc_main$9, [["__scopeId", "data-v-6a188355"]]);
const _sfc_main$8 = {
  __name: "Navigation",
  __ssrInlineRender: true,
  props: {
    languages: {
      type: Object,
      required: true
    },
    user: {
      type: Object,
      default: null
    }
  },
  emits: ["changeLang", "jumpToSection", "mobileMenuClick"],
  setup(__props, { emit: __emit }) {
    const props = __props;
    const lang = inject("lang");
    const currentLang = inject("currentLanguage");
    const isMobileMenuOpen = ref(false);
    const flagMap = {
      en: "us-flag.svg",
      et: "et-flag.svg",
      ru: "ru-flag.svg",
      lv: "lv-flag.svg",
      lt: "lt-flag.svg"
    };
    function capitalize(str) {
      if (!str) return "";
      return str.charAt(0).toUpperCase() + str.slice(1).toLowerCase();
    }
    const active = ref("signin");
    return (_ctx, _push, _parent, _attrs) => {
      var _a, _b, _c, _d, _e, _f, _g, _h, _i, _j, _k, _l, _m, _n, _o;
      _push(`<!--[--><div id="lang-selector-dropdown" class="cursor-pointer z-[9999999999999999999] hidden md:block fixed right-[20px] top-[125px] p-[15px] bg-[#0B2526]/30 text-white px-5 py-4 rounded-bl-[15px] rounded-tl-[15px] font-mono font-semibold" data-v-c3eb7bbd><div class="relative flex items-center justify-center gap-x-2.5" data-v-c3eb7bbd><img${ssrRenderAttr("src", `/images/flags/${flagMap[unref(currentLang)]}`)}${ssrRenderAttr("alt", `${unref(lang).name} flag`)} loading="eager" class="w-6 h-4 object-cover rounded-sm" data-v-c3eb7bbd><span class="flex items-center justify-between text-[13px]" data-v-c3eb7bbd>${ssrInterpolate(__props.languages[unref(currentLang)].name)}</span><span class="flex items-center justify-between text-[13px]" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "chevron-down",
        class: "text-white/60"
      }, null, _parent));
      _push(`</span></div><div id="languages-dropdown-options" class="absolute hidden flex-col gap-y-2.5 bg-[#0B2526] text-white p-2.5 rounded-[7px] font-mono font-semibold" data-v-c3eb7bbd><!--[-->`);
      ssrRenderList(__props.languages, (lang2, code) => {
        _push(`<div class="${ssrRenderClass([[unref(currentLang) === code ? "bg-[#2c62661c]" : "hover:bg-[#2c62661c]"], "flex items-center gap-x-2 py-1.5 px-2 rounded-[5px] cursor-pointer transition"])}" data-v-c3eb7bbd><img${ssrRenderAttr("src", `/images/flags/${flagMap[code]}`)} loading="eager"${ssrRenderAttr("alt", `${lang2.name} flag`)} class="w-6 h-4 object-cover rounded-sm" data-v-c3eb7bbd><span class="text-[13px]" data-v-c3eb7bbd>${ssrInterpolate(lang2.name)}</span></div>`);
      });
      _push(`<!--]--></div></div><nav class="navigation fixed top-0 left-0 right-0 z-[100000000] pt-[42px] pb-[17px] max-lg:container mx-auto lg:mx-[50px] px-9 lg:px-0 flex items-center justify-between" data-v-c3eb7bbd><div class="navigation-item flex lg:hidden items-center gap-2" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/",
        class: "inline-flex items-center"
      }, {
        default: withCtx((_2, _push2, _parent2, _scopeId) => {
          var _a2, _b2, _c2, _d2, _e2, _f2, _g2, _h2, _i2, _j2, _k2, _l2, _m2, _n2, _o2, _p, _q, _r;
          if (_push2) {
            _push2(`<img src="/images/logo.svg"${ssrRenderAttr("alt", (_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.logo)} loading="eager" class="h-8" data-v-c3eb7bbd${_scopeId}><div class="text-white font-bold min-[420px]:text-[3.5vw] logo-name text-[14px]" data-v-c3eb7bbd${_scopeId}>${ssrInterpolate(capitalize((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.footer) == null ? void 0 : _f2.safe))}<span class="text-[#22D15E]" data-v-c3eb7bbd${_scopeId}>${ssrInterpolate(capitalize((_i2 = (_h2 = (_g2 = unref(lang)) == null ? void 0 : _g2.landing) == null ? void 0 : _h2.footer) == null ? void 0 : _i2.pocket))}</span></div>`);
          } else {
            return [
              createVNode("img", {
                src: "/images/logo.svg",
                alt: (_l2 = (_k2 = (_j2 = unref(lang)) == null ? void 0 : _j2.landing) == null ? void 0 : _k2.navigation) == null ? void 0 : _l2.logo,
                loading: "eager",
                class: "h-8"
              }, null, 8, ["alt"]),
              createVNode("div", { class: "text-white font-bold min-[420px]:text-[3.5vw] logo-name text-[14px]" }, [
                createTextVNode(toDisplayString(capitalize((_o2 = (_n2 = (_m2 = unref(lang)) == null ? void 0 : _m2.landing) == null ? void 0 : _n2.footer) == null ? void 0 : _o2.safe)), 1),
                createVNode("span", { class: "text-[#22D15E]" }, toDisplayString(capitalize((_r = (_q = (_p = unref(lang)) == null ? void 0 : _p.landing) == null ? void 0 : _q.footer) == null ? void 0 : _r.pocket)), 1)
              ])
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div><div class="hidden lg:flex items-center gap-6" data-v-c3eb7bbd><a href="#hero" class="navigation-item text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="navigation-item w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "Home-2",
        size: "xl"
      }, null, _parent));
      _push(`</div><span data-v-c3eb7bbd>${ssrInterpolate((_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.navigation) == null ? void 0 : _c.home)}</span></div></a><a href="#transaction-path" class="navigation-item text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "routing-2",
        size: "xl"
      }, null, _parent));
      _push(`</div><span data-v-c3eb7bbd>${ssrInterpolate((_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.navigation) == null ? void 0 : _f.transactionRoadmap)}</span></div></a><a href="#features" class="navigation-item text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "star-6",
        size: "xl"
      }, null, _parent));
      _push(`</div><span data-v-c3eb7bbd>${ssrInterpolate((_i = (_h = (_g = unref(lang)) == null ? void 0 : _g.landing) == null ? void 0 : _h.navigation) == null ? void 0 : _i.features)}</span></div></a></div><div class="navigation-item hidden lg:flex items-center gap-2" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(unref(Link), {
        href: "/",
        class: "inline-flex items-center gap-2"
      }, {
        default: withCtx((_2, _push2, _parent2, _scopeId) => {
          var _a2, _b2, _c2, _d2, _e2, _f2, _g2, _h2, _i2, _j2, _k2, _l2;
          if (_push2) {
            _push2(`<img src="/images/logo.svg" alt="SafePocket" loading="eager" class="h-10" data-v-c3eb7bbd${_scopeId}><div class="text-white font-bold text-lg logo-name" data-v-c3eb7bbd${_scopeId}>${ssrInterpolate(capitalize((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.footer) == null ? void 0 : _c2.safe))}<span class="text-[#22D15E]" data-v-c3eb7bbd${_scopeId}>${ssrInterpolate(capitalize((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.footer) == null ? void 0 : _f2.pocket))}</span></div>`);
          } else {
            return [
              createVNode("img", {
                src: "/images/logo.svg",
                alt: "SafePocket",
                loading: "eager",
                class: "h-10"
              }),
              createVNode("div", { class: "text-white font-bold text-lg logo-name" }, [
                createTextVNode(toDisplayString(capitalize((_i2 = (_h2 = (_g2 = unref(lang)) == null ? void 0 : _g2.landing) == null ? void 0 : _h2.footer) == null ? void 0 : _i2.safe)), 1),
                createVNode("span", { class: "text-[#22D15E]" }, toDisplayString(capitalize((_l2 = (_k2 = (_j2 = unref(lang)) == null ? void 0 : _j2.landing) == null ? void 0 : _k2.footer) == null ? void 0 : _l2.pocket)), 1)
              ])
            ];
          }
        }),
        _: 1
      }, _parent));
      _push(`</div><div class="hidden lg:flex items-center gap-6" data-v-c3eb7bbd><a href="#faq" class="navigation-item text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "message-question",
        size: "xl"
      }, null, _parent));
      _push(`</div><span data-v-c3eb7bbd>${ssrInterpolate((_l = (_k = (_j = unref(lang)) == null ? void 0 : _j.landing) == null ? void 0 : _k.navigation) == null ? void 0 : _l.faq)}</span></div></a><a href="#contactUs" class="navigation-item text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd>`);
      _push(ssrRenderComponent(Icon, {
        name: "Call-3",
        size: "xl"
      }, null, _parent));
      _push(`</div><span data-v-c3eb7bbd>${ssrInterpolate((_o = (_n = (_m = unref(lang)) == null ? void 0 : _m.landing) == null ? void 0 : _n.navigation) == null ? void 0 : _o.contactUs)}</span></div></a>`);
      if (!props.user) {
        _push(`<div class="border-2 border-[#22D15E80] rounded-xl p-1 flex items-center gap-2" data-v-c3eb7bbd>`);
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("login", { tab: "register" }),
          onClick: ($event) => active.value = "signup",
          class: [
            "px-3 flex items-center gap-2 rounded-xl transition-colors",
            active.value === "signup" ? "bg-ex-success text-white py-2" : "text-ex-success hover:!text-white"
          ]
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a2, _b2, _c2, _d2, _e2, _f2;
            if (_push2) {
              _push2(`<div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd${_scopeId}>`);
              _push2(ssrRenderComponent(Icon, {
                name: "user-add-2",
                size: "xl"
              }, null, _parent2, _scopeId));
              _push2(`</div><span data-v-c3eb7bbd${_scopeId}>${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.signUp)}</span>`);
            } else {
              return [
                createVNode("div", { class: "w-6 h-6 flex items-center justify-center" }, [
                  createVNode(Icon, {
                    name: "user-add-2",
                    size: "xl"
                  })
                ]),
                createVNode("span", null, toDisplayString((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.signUp), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("login"),
          onClick: ($event) => active.value = "signin",
          class: [
            "px-4 py-2 flex items-center gap-2 rounded-xl transition-colors",
            active.value === "signin" ? "bg-ex-success text-white" : "text-ex-success hover:!text-ex-gray2"
          ]
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a2, _b2, _c2, _d2, _e2, _f2;
            if (_push2) {
              _push2(`<div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd${_scopeId}>`);
              _push2(ssrRenderComponent(Icon, {
                name: "Login-3",
                size: "xl"
              }, null, _parent2, _scopeId));
              _push2(`</div><span data-v-c3eb7bbd${_scopeId}>${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.signIn)}</span>`);
            } else {
              return [
                createVNode("div", { class: "w-6 h-6 flex items-center justify-center" }, [
                  createVNode(Icon, {
                    name: "Login-3",
                    size: "xl"
                  })
                ]),
                createVNode("span", null, toDisplayString((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.signIn), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</div>`);
      } else {
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("dashboard"),
          class: "bg-green-600 flex items-center gap-2 text-white px-3 py-2 rounded-xl hover:!text-ex-gray2 transition-colors"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a2, _b2, _c2, _d2, _e2, _f2;
            if (_push2) {
              _push2(`<div class="w-6 h-6 flex items-center justify-center mt-1" data-v-c3eb7bbd${_scopeId}>`);
              _push2(ssrRenderComponent(Icon, {
                name: "Login-3",
                size: "xl"
              }, null, _parent2, _scopeId));
              _push2(`</div><span data-v-c3eb7bbd${_scopeId}>${ssrInterpolate(props.user.first_name)} ${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.dashboard)}</span>`);
            } else {
              return [
                createVNode("div", { class: "w-6 h-6 flex items-center justify-center mt-1" }, [
                  createVNode(Icon, {
                    name: "Login-3",
                    size: "xl"
                  })
                ]),
                createVNode("span", null, toDisplayString(props.user.first_name) + " " + toDisplayString((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.dashboard), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
      }
      _push(`</div><div class="flex lg:hidden items-center gap-4" data-v-c3eb7bbd>`);
      if (!props.user) {
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("login"),
          class: "bg-ex-success flex items-center gap-2 text-white pr-4 py-2 max-[400px]:text-[4vw] rounded-xl hover:bg-ex-success-dark transition-colors"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a2, _b2, _c2, _d2, _e2, _f2;
            if (_push2) {
              _push2(`<div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd${_scopeId}>`);
              _push2(ssrRenderComponent(Icon, {
                class: "max-[400px]:text-[5vw]",
                name: "Login-3",
                size: "xl"
              }, null, _parent2, _scopeId));
              _push2(`</div><span data-v-c3eb7bbd${_scopeId}>${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.signIn)}</span>`);
            } else {
              return [
                createVNode("div", { class: "w-6 h-6 flex items-center justify-center" }, [
                  createVNode(Icon, {
                    class: "max-[400px]:text-[5vw]",
                    name: "Login-3",
                    size: "xl"
                  })
                ]),
                createVNode("span", null, toDisplayString((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.signIn), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
      } else {
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("dashboard"),
          class: "bg-green-600 flex items-center gap-2 text-white pr-4 py-2 max-[400px]:text-[4vw] rounded-xl hover:!text-ex-gray2 transition-colors"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a2, _b2, _c2, _d2, _e2, _f2;
            if (_push2) {
              _push2(`<div class="w-6 h-6 flex items-center justify-center mt-1" data-v-c3eb7bbd${_scopeId}>`);
              _push2(ssrRenderComponent(Icon, {
                name: "Login-3",
                size: "xl"
              }, null, _parent2, _scopeId));
              _push2(`</div><span data-v-c3eb7bbd${_scopeId}>${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.dashboard)}</span>`);
            } else {
              return [
                createVNode("div", { class: "w-6 h-6 flex items-center justify-center mt-1" }, [
                  createVNode(Icon, {
                    name: "Login-3",
                    size: "xl"
                  })
                ]),
                createVNode("span", null, toDisplayString((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.dashboard), 1)
              ];
            }
          }),
          _: 1
        }, _parent));
      }
      _push(`<button class="mobile-menu-icon text-white p-1.5 min-[365px]:p-2.5 border border-solid border-[#0000001A] rounded-[10px] flex items-center justify-enter" data-v-c3eb7bbd><svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-c3eb7bbd><mask id="mask0_2035_66239" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="25" height="25" data-v-c3eb7bbd><path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M21.9741 7.52863C21.9741 9.57414 20.3152 11.233 18.2697 11.233C16.2242 11.233 14.5662 9.57414 14.5662 7.52863C14.5662 5.48313 16.2242 3.82422 18.2697 3.82422C20.3152 3.82422 21.9741 5.48313 21.9741 7.52863Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-c3eb7bbd></path><path fill-rule="evenodd" clip-rule="evenodd" d="M11.2329 7.52863C11.2329 9.57414 9.57487 11.233 7.52846 11.233C5.48386 11.233 3.82495 9.57414 3.82495 7.52863C3.82495 5.48313 5.48386 3.82422 7.52846 3.82422C9.57487 3.82422 11.2329 5.48313 11.2329 7.52863Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-c3eb7bbd></path><path fill-rule="evenodd" clip-rule="evenodd" d="M21.9741 18.2044C21.9741 20.2499 20.3152 21.9079 18.2697 21.9079C16.2242 21.9079 14.5662 20.2499 14.5662 18.2044C14.5662 16.1589 16.2242 14.5 18.2697 14.5C20.3152 14.5 21.9741 16.1589 21.9741 18.2044Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-c3eb7bbd></path><path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M11.2329 18.2044C11.2329 20.2499 9.57487 21.9079 7.52846 21.9079C5.48386 21.9079 3.82495 20.2499 3.82495 18.2044C3.82495 16.1589 5.48386 14.5 7.52846 14.5C9.57487 14.5 11.2329 16.1589 11.2329 18.2044Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-c3eb7bbd></path></mask><g mask="url(#mask0_2035_66239)" data-v-c3eb7bbd><rect width="24.2" height="24.2" transform="translate(0.800049 0.799805)" fill="white" data-v-c3eb7bbd></rect></g></svg></button></div>`);
      ssrRenderTeleport(_push, (_push2) => {
        var _a2, _b2, _c2, _d2, _e2, _f2, _g2, _h2, _i2, _j2, _k2, _l2, _m2, _n2, _o2, _p, _q, _r;
        if (isMobileMenuOpen.value) {
          _push2(`<div class="fixed inset-0 z-[9999999999] md:hidden" data-v-c3eb7bbd><div class="fixed inset-0 bg-[#0B3B2D]/95 backdrop-blur-sm p-4" data-v-c3eb7bbd><div class="flex items-center justify-between mb-8" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><img src="/images/logo.svg" alt="{{ lang?.landing?.navigation?.logo }}" loading="eager" class="h-8" data-v-c3eb7bbd><span class="text-white font-bold text-xl" data-v-c3eb7bbd>${ssrInterpolate((_c2 = (_b2 = (_a2 = unref(lang)) == null ? void 0 : _a2.landing) == null ? void 0 : _b2.navigation) == null ? void 0 : _c2.logo)}</span></div><button class="text-white/80 hover:!text-white transition-colors" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "close-circle",
            size: "2xl"
          }, null, _parent));
          _push2(`</button></div><div class="flex flex-col gap-8 mt-12" data-v-c3eb7bbd><a href="#hero" class="text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "Home-2",
            size: "xl"
          }, null, _parent));
          _push2(`</div><span class="text-xl" data-v-c3eb7bbd>${ssrInterpolate((_f2 = (_e2 = (_d2 = unref(lang)) == null ? void 0 : _d2.landing) == null ? void 0 : _e2.navigation) == null ? void 0 : _f2.home)}</span></div></a><a href="#transaction-path" class="text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "routing-2",
            size: "xl"
          }, null, _parent));
          _push2(`</div><span class="text-xl" data-v-c3eb7bbd>${ssrInterpolate((_i2 = (_h2 = (_g2 = unref(lang)) == null ? void 0 : _g2.landing) == null ? void 0 : _h2.navigation) == null ? void 0 : _i2.transactionRoadmap)}</span></div></a><a href="#features" class="text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex text-white items-center justify-center" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "star-6",
            size: "xl"
          }, null, _parent));
          _push2(`</div><span class="text-xl" data-v-c3eb7bbd>${ssrInterpolate((_l2 = (_k2 = (_j2 = unref(lang)) == null ? void 0 : _j2.landing) == null ? void 0 : _k2.navigation) == null ? void 0 : _l2.features)}</span></div></a><a href="#faq" class="text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "message-question",
            size: "xl"
          }, null, _parent));
          _push2(`</div><span class="text-xl" data-v-c3eb7bbd>${ssrInterpolate((_o2 = (_n2 = (_m2 = unref(lang)) == null ? void 0 : _m2.landing) == null ? void 0 : _n2.navigation) == null ? void 0 : _o2.faq)}</span></div></a><a href="#final" class="text-white hover:!text-ex-success transition-colors" data-v-c3eb7bbd><div class="flex items-center gap-2" data-v-c3eb7bbd><div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd>`);
          _push2(ssrRenderComponent(Icon, {
            name: "Call-3",
            size: "xl"
          }, null, _parent));
          _push2(`</div><span class="text-xl" data-v-c3eb7bbd>${ssrInterpolate((_r = (_q = (_p = unref(lang)) == null ? void 0 : _p.landing) == null ? void 0 : _q.navigation) == null ? void 0 : _r.contactUs)}</span></div></a>`);
          if (!props.user) {
            _push2(ssrRenderComponent(unref(Link), {
              href: _ctx.route("login", { tab: "register" }),
              onClick: ($event) => isMobileMenuOpen.value = false,
              class: "text-white hover:!text-ex-success transition-colors"
            }, {
              default: withCtx((_2, _push3, _parent2, _scopeId) => {
                var _a3, _b3, _c3, _d3, _e3, _f3;
                if (_push3) {
                  _push3(`<div class="flex items-center gap-2" data-v-c3eb7bbd${_scopeId}><div class="w-6 h-6 flex items-center justify-center" data-v-c3eb7bbd${_scopeId}>`);
                  _push3(ssrRenderComponent(Icon, {
                    name: "user-add-2",
                    size: "xl"
                  }, null, _parent2, _scopeId));
                  _push3(`</div><span class="text-xl" data-v-c3eb7bbd${_scopeId}>${ssrInterpolate((_c3 = (_b3 = (_a3 = unref(lang)) == null ? void 0 : _a3.landing) == null ? void 0 : _b3.navigation) == null ? void 0 : _c3.signUp)}</span></div>`);
                } else {
                  return [
                    createVNode("div", { class: "flex items-center gap-2" }, [
                      createVNode("div", { class: "w-6 h-6 flex items-center justify-center" }, [
                        createVNode(Icon, {
                          name: "user-add-2",
                          size: "xl"
                        })
                      ]),
                      createVNode("span", { class: "text-xl" }, toDisplayString((_f3 = (_e3 = (_d3 = unref(lang)) == null ? void 0 : _d3.landing) == null ? void 0 : _e3.navigation) == null ? void 0 : _f3.signUp), 1)
                    ])
                  ];
                }
              }),
              _: 1
            }, _parent));
          } else {
            _push2(`<!---->`);
          }
          _push2(`</div><div class="flex flex-col gap-2.5 mt-8" data-v-c3eb7bbd><!--[-->`);
          ssrRenderList(__props.languages, (lang2, code) => {
            _push2(`<div class="${ssrRenderClass([{ "active-lang": unref(currentLang) === code }, "flex items-center text-white font-mono text-[18px] py-1.5 px-1 relative rounded-[5px]"])}" data-v-c3eb7bbd><img${ssrRenderAttr("src", `/images/flags/${flagMap[code]}`)} loading="eager"${ssrRenderAttr("alt", `${lang2 == null ? void 0 : lang2.name} flag`)} class="w-6 h-4 object-cover rounded-sm mr-2" data-v-c3eb7bbd><span data-v-c3eb7bbd>${ssrInterpolate(lang2 == null ? void 0 : lang2.name)}</span></div>`);
          });
          _push2(`<!--]--></div></div></div>`);
        } else {
          _push2(`<!---->`);
        }
      }, "body", false, _parent);
      _push(`</nav><!--]-->`);
    };
  }
};
const _sfc_setup$8 = _sfc_main$8.setup;
_sfc_main$8.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/Navigation.vue");
  return _sfc_setup$8 ? _sfc_setup$8(props, ctx) : void 0;
};
const Navigation = /* @__PURE__ */ _export_sfc(_sfc_main$8, [["__scopeId", "data-v-c3eb7bbd"]]);
const zIndex$5 = 10;
const element$5 = "#hero";
const _sfc_main$7 = {
  __name: "Hero",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    }
  },
  setup(__props, { expose: __expose }) {
    const gsap2 = inject("gsap");
    const lang = inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    ref(null);
    let carouselInterval;
    const currentSlide = ref(0);
    const props = __props;
    let enterTimeline;
    let exitTimeline;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.set(".left-hand", { bottom: "20px" }, 0);
      enterTimeline.fromTo(
        ".animate-fade-entrance",
        { opacity: 0 },
        { opacity: 1, duration: 2 },
        "<"
      );
      enterTimeline.fromTo(".animate-slide-in-bottom", { y: "100%" }, { y: 0, duration: 2 }, "<");
      enterTimeline.fromTo(
        ".left-hand",
        { x: "-100%" },
        {
          scale: 1,
          x: 0,
          duration: 2
        },
        "<"
      );
      enterTimeline.fromTo(
        ".right-hand",
        { x: "100%" },
        {
          scale: 1,
          x: 0,
          duration: 2
        },
        "<"
      );
      enterTimeline.fromTo(
        "#lang-selector-dropdown",
        { x: "100%" },
        { x: 0, duration: 2 },
        "<"
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      exitTimeline.to(".hero-section-bg", { borderRadius: 0, duration: 3, margin: 0 }, "<");
      exitTimeline.to("#lang-selector-dropdown", { x: "2vw", duration: 3 }, "<");
      exitTimeline.to(".navigation", { duration: 3, padding: 20 }, "<");
      exitTimeline.fromTo(".animate-fade-entrance", { y: 0 }, { y: "-1000%" }, "<");
      exitTimeline.fromTo(".animate-slide-in-bottom", { y: 0 }, { y: "1000%" }, "<");
      exitTimeline.fromTo(
        ".left-hand",
        {
          scale: 1,
          x: 0,
          rotate: 0
        },
        {
          scale: 2,
          x: "14vw",
          y: "-13vh",
          duration: 1
        },
        "<"
      );
      exitTimeline.fromTo(
        ".right-hand",
        {
          scale: 1,
          x: 0,
          rotate: 0
        },
        {
          scale: 2,
          x: "-14vw",
          y: "-13vh",
          duration: 1
        },
        "<"
      );
      exitTimeline.fromTo(
        ".left-hand",
        { x: "14vw", y: "-13vh", rotate: 0 },
        {
          scale: 1,
          y: "-46vh",
          rotate: -30,
          x: () => {
            if (isMobile)
              return "-100%";
            else
              return -100;
          },
          duration: 1,
          delay: 1
        },
        ">0.5"
      );
      exitTimeline.fromTo(
        ".right-hand",
        { x: "-14vw", y: "-13vh", rotate: 0 },
        {
          scale: 1,
          x: () => {
            if (isMobile)
              return "100%";
            else
              return 30;
          },
          y: "11vh",
          rotate: 0,
          duration: 1
        },
        "<"
      );
      exitTimeline.to("#hero", { scale: 0.9, duration: 1 }, "<");
      exitTimeline.to(".hero-section-bg-wrapper", { backgroundColor: "transparent" }, "<");
      exitTimeline.fromTo(".navigation-item, .navigation-item i, .logo-name", { color: "white" }, { color: "#1E1E1E" }, "<");
      exitTimeline.fromTo(".mobile-menu-icon svg g rect", { fill: "white" }, { fill: "black" }, "<");
      if (isMobile) {
        exitTimeline.fromTo(".navigation", { backgroundColor: "transparent", boxShadow: "unset" }, { backgroundColor: "#D0FFF3", boxShadow: "0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1)" }, "<");
      }
      exitTimeline.fromTo(".navigation", { borderColor: "#FFFFFF1A" }, { borderColor: "#0000001A" }, "<");
      exitTimeline.set("#hero", { zIndex: 0 }, ">");
      exitTimeline.to("#hero", { opacity: 0, duration: 0.5 }, "<");
      return exitTimeline;
    };
    __expose({ enterAnimations, exitAnimations, zIndex: zIndex$5, element: element$5 });
    onMounted(() => {
      carouselInterval = setInterval(() => {
        currentSlide.value = (currentSlide.value + 1) % props.settings.slides.length;
      }, 5e3);
      const stars = document.querySelectorAll(".animated-stars-wrapper > div");
      stars.forEach((star, index) => {
        if (index <= 4)
          setTimeout(() => {
            star.classList.add("animate-star-fade");
          }, 1e3);
        if (index > 4 && index <= 8)
          setTimeout(() => {
            star.classList.add("animate-star-fade");
          }, 1e4);
        if (index > 8 && index <= 12)
          setTimeout(() => {
            star.classList.add("animate-star-fade");
          }, 2e4);
        if (index > 12 && index <= 16)
          setTimeout(() => {
            star.classList.add("animate-star-fade");
          }, 3e4);
        if (index > 16 && index < 18)
          setTimeout(() => {
            star.classList.add("animate-star-fade");
          }, 4e5);
      });
    });
    const selectedRole = ref("seller");
    const roleSelectorClicked = ref(false);
    const goodsName = ref("");
    const goodsPrice = ref("");
    onUnmounted(() => {
      clearInterval(carouselInterval);
    });
    const goodsNameError = ref(false);
    const goodsPriceError = ref(false);
    return (_ctx, _push, _parent, _attrs) => {
      var _a, _b, _c, _d, _e, _f, _g, _h, _i, _j, _k, _l, _m, _n, _o, _p, _q, _r, _s, _t, _u, _v, _w, _x;
      _push(`<section${ssrRenderAttrs(mergeProps({
        style: unref(isMobile) ? "" : "top: 0 !important;left: 0 !important;right: 0 !important;bottom: 0 !important;",
        id: "hero",
        class: unref(isMobile) ? "min-h-screen z-10 w-full overflow-hidden relative" : "min-h-screen z-10 top-0 left-0 right-0 bottom-0 fixed w-full overflow-hidden"
      }, _attrs))} data-v-bd616e9a><div class="absolute inset-0 transition-all duration-1000 hero-section-bg-wrapper bg-[#E7FFF9]" data-v-bd616e9a><div class="absolute inset-0 bg-gradient-to-b from-[#145442] to-[#0B2526] m-5 rounded-[50px] lg:rounded-[20px] hero-section-bg" data-v-bd616e9a></div></div><div class="relative z-10 mt-10 container mx-auto px-4 h-full flex flex-col items-center justify-start md:justify-center transition-all duration-500" data-v-bd616e9a><div class="content-to-scale-down text-center mb-16 h-full max-[430px]:w-[86%]" data-v-bd616e9a><h1 class="${ssrRenderClass(`text-[20px] ${unref(currentLang) === "en" ? "min-[380px]:text-[clamp(26px,5.3vw,72px)]" : "min-[380px]:text-[clamp(26px,4vw,72px)]"} mt-[clamp(68px,12vw,120px)] font-bold text-white mb-[clamp(18px,2vw,50px)] leading-tight tracking-tight animate-fade-entrance`)}" data-v-bd616e9a>${ssrInterpolate(__props.settings.section_title[unref(currentLang)] ?? "")}<br data-v-bd616e9a> ${ssrInterpolate(__props.settings.section_subtitle[unref(currentLang)] ?? "")}</h1><div class="relative animate-fade-entrance flex items-center justify-center" data-v-bd616e9a><div class="max-[400px]:gap-[10px] max-[400px]:py-0 max-[400px]:px-[14px] flex flex-col w-max min-[800px]:flex-row min-[800px]::items-center gap-5 min-[800px]::gap-3.5 px-[clamp(12px,20px,25px)] py-[clamp(10px,1vw,16px)] bg-black/10 backdrop-blur-sm p-3 rounded-[32px]" data-v-bd616e9a><div class="relative w-full md:w-auto flex items-center gap-3.5 md:flex-shrink-0 md:px-4" data-v-bd616e9a><span class="max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)] font-medium text-white" data-v-bd616e9a>${ssrInterpolate((_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.hero) == null ? void 0 : _c.im)}</span><div class="flex cursor-pointer items-center justify-between gap-[2px] relative" data-v-bd616e9a><span class="w-max bg-none appearance-none bg-transparent max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)] text-white p-0 font-bold border-none" data-v-bd616e9a>${ssrInterpolate(selectedRole.value === "seller" ? (_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.hero) == null ? void 0 : _f.sellerOption : (_i = (_h = (_g = unref(lang)) == null ? void 0 : _g.landing) == null ? void 0 : _h.hero) == null ? void 0 : _i.buyerOption)}</span>`);
      if (roleSelectorClicked.value) {
        _push(`<div class="absolute rounded-[8px] py-2.5 lg:w-[10vw] w-[100px] z-[99] top-[38px] flex flex-col gap-[5px] bg-[#0B2526]" data-v-bd616e9a><span class="max-[400px]:text-[14px] cursor-pointer hover:bg-[#0B2526]/30 text-[clamp(14px,1.4vw,22px)] text-white font-bold" data-v-bd616e9a>${ssrInterpolate((_l = (_k = (_j = unref(lang)) == null ? void 0 : _j.landing) == null ? void 0 : _k.hero) == null ? void 0 : _l.sellerOption)}</span><span class="max-[400px]:text-[14px] cursor-pointer hover:bg-[#0B2526]/30 text-[clamp(14px,1.4vw,22px)] text-white font-bold" data-v-bd616e9a>${ssrInterpolate((_o = (_n = (_m = unref(lang)) == null ? void 0 : _m.landing) == null ? void 0 : _n.hero) == null ? void 0 : _o.buyerOption)}</span></div>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<input type="hidden"${ssrRenderAttr("value", selectedRole.value)} data-v-bd616e9a><svg width="23" height="22" viewBox="0 0 23 22" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><mask id="mask0_3501_58612" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="23" height="22" data-v-bd616e9a><g clip-path="url(#clip0_3501_58612)" data-v-bd616e9a><path d="M10.3799 15.2257C10.2123 15.0973 10.0514 14.9604 9.89774 14.8156C8.38818 13.2573 7.14344 11.4629 6.21274 9.5031C6.03562 9.21088 5.94113 8.87606 5.93936 8.53436C5.93758 8.19265 6.02858 7.85687 6.20265 7.56282C6.37672 7.26877 6.62733 7.02748 6.92776 6.86468C7.22819 6.70187 7.56718 6.62366 7.90857 6.63838C9.06196 6.47219 10.2268 6.39813 11.3919 6.41691C12.5225 6.4065 13.6526 6.47183 14.7745 6.61248C15.1884 6.68465 15.596 6.78917 15.9936 6.92507C16.2632 7.05934 16.4905 7.26532 16.6506 7.52038C16.8107 7.77543 16.8973 8.06968 16.9011 8.3708V8.42258C16.83 8.8411 16.7037 9.24831 16.5252 9.6335C15.5994 11.5497 14.3706 13.304 12.8862 14.8289C12.4914 15.2303 11.9764 15.4916 11.4194 15.5733C11.0417 15.5906 10.6712 15.4667 10.3799 15.2257Z" fill="#717375" data-v-bd616e9a></path></g></mask><g mask="url(#mask0_3501_58612)" data-v-bd616e9a><rect width="22" height="22" transform="translate(0.400024)" fill="white" data-v-bd616e9a></rect></g><defs data-v-bd616e9a><clipPath id="clip0_3501_58612" data-v-bd616e9a><rect width="22" height="22" fill="white" transform="translate(0.400024)" data-v-bd616e9a></rect></clipPath></defs></svg></div><input type="text"${ssrRenderAttr("placeholder", (_r = (_q = (_p = unref(lang)) == null ? void 0 : _p.landing) == null ? void 0 : _q.hero) == null ? void 0 : _r.goodsPlaceholder)}${ssrRenderAttr("value", goodsName.value)} required class="${ssrRenderClass([
        "w-[clamp(153px,12vw,183px)] flex-grow bg-transparent text-white px-3 pb-2.5 placeholder-white/20 max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)]",
        "border-0 border-b",
        "focus:outline-none focus:ring-0 focus:border focus:border-white/20 focus:rounded-md",
        goodsNameError.value ? "animate-shake !border-red-600" : "border-white/10"
      ])}" data-v-bd616e9a></div><div class="relative w-full md:w-auto md:flex-shrink-0 flex items-center gap-3.5" data-v-bd616e9a><span class="text-white font-bold max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)]" data-v-bd616e9a>${ssrInterpolate((_u = (_t = (_s = unref(lang)) == null ? void 0 : _s.landing) == null ? void 0 : _t.hero) == null ? void 0 : _u.pricePlaceholder)}</span><input type="number" placeholder="800"${ssrRenderAttr("value", goodsPrice.value)} required class="${ssrRenderClass([
        "w-[clamp(153px,12vw,183px)] flex-grow bg-transparent text-white px-3 pb-2.5 placeholder-white/20 max-[400px]:text-[14px] text-[clamp(14px,1.4vw,22px)]",
        "border-0 border-b",
        "focus:outline-none focus:ring-0 focus:border focus:border-white/20 focus:rounded-md",
        goodsPriceError.value ? "animate-shake !border-red-600" : "border-white/10"
      ])}" data-v-bd616e9a></div><div class="relative w-full md:w-auto md:flex-shrink-0 animated-stars-wrapper" data-v-bd616e9a><div class="absolute -top-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-1" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-[80%] -translate-y-1/2 -right-4 w-3.5 h-3.5 animate-float-2" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -bottom-4 left-[35%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-[80%] -translate-y-1/2 -left-4 w-3.5 h-3.5 animate-float-3" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -bottom-6 left-[15%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -top-5 left-[85%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-0 -translate-y-1/2 -right-3 w-3.5 h-3.5 animate-float-2" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-[110%] -translate-y-1/2 right-0 w-3.5 h-3.5 animate-float-2" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -bottom-6 left-1/2 -translate-x-1/2 w-3.5 h-3.5 animate-float-4" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-1/2 -translate-y-1/2 -right-6 w-3.5 h-3.5 animate-float-2" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-[110%] -translate-y-1/2 left-0 w-3.5 h-3.5 animate-float-3" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-0 -translate-y-1/2 -left-3 w-3.5 h-3.5 animate-float-3" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -top-4 left-[35%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute top-1/2 -translate-y-1/2 -left-6 w-3.5 h-3.5 animate-float-3" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -top-6 left-[65%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -bottom-6 left-[65%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -bottom-5 left-[85%] -translate-x-1/2 w-3.5 h-3.5 animate-float-4" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><div class="absolute -top-6 left-[15%] -translate-x-1/2 w-3.5 h-3.5 animate-float-1" data-v-bd616e9a><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><path d="M7.00499 14C6.75552 11.2539 6.52602 9.67618 5.76764 8.70756C4.87954 7.56919 3.25303 7.29957 3.0598e-07 7C3.37277 6.69044 4.98931 6.41084 5.85745 5.16263C6.53599 4.19401 6.75552 2.62625 6.99501 3.06198e-07C7.24448 2.73609 7.47398 4.32382 8.22238 5.28245C9.12046 6.43081 10.737 6.70043 14 7C10.9964 7.2796 9.38988 7.52924 8.46187 8.45792C7.53386 9.38659 7.27441 11.0043 7.00499 14Z" fill="#22D15E" data-v-bd616e9a></path></svg></div><button class="max-[400px]:text-[14px] w-full bg-gradient-to-r from-[#42FF8A] to-[#00E7B1] hover:opacity-90 transition-opacity rounded-[20px] px-[clamp(12px,1.5vw,20px)] py-[clamp(10px,14px,18px)] text-[#103E35] text-lg font-bold flex items-center justify-center gap-2" data-v-bd616e9a><svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-bd616e9a><mask id="mask0_1933_4314" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="25" height="25" data-v-bd616e9a><path d="M12.0979 8.58459V15.6173" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-bd616e9a></path><path d="M15.6185 12.0998H8.57861" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-bd616e9a></path><path fill-rule="evenodd" clip-rule="evenodd" d="M2.77295 12.1C2.77295 5.10522 5.10522 2.77295 12.1 2.77295C19.0948 2.77295 21.4271 5.10522 21.4271 12.1C21.4271 19.0948 19.0948 21.4271 12.1 21.4271C5.10522 21.4271 2.77295 19.0948 2.77295 12.1Z" stroke="#717375" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" data-v-bd616e9a></path></mask><g mask="url(#mask0_1933_4314)" data-v-bd616e9a><rect width="24.2" height="24.2" fill="#103E35" data-v-bd616e9a></rect></g></svg><span class="text-[clamp(14px,1.4vw,22px)]" data-v-bd616e9a>${ssrInterpolate((_x = (_w = (_v = unref(lang)) == null ? void 0 : _v.landing) == null ? void 0 : _w.hero) == null ? void 0 : _x.createTransaction)}</span></button></div></div></div><div class="relative w-screen -mx-[calc((100vw-100%)/2)] -z-[1]" data-v-bd616e9a><div class="flex items-center justify-center px-4 md:px-8" data-v-bd616e9a><div class="w-full lg:w-[32%] min-[901px]:w-1/2 relative z-10 animate-slide-in-bottom" data-v-bd616e9a><button class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-4 md:-translate-x-12 z-10 carousel-button" data-v-bd616e9a><div class="text-white/80 hover:text-white transition-colors" data-v-bd616e9a>`);
      _push(ssrRenderComponent(Icon, {
        name: "arrow-left-1",
        size: "2xl"
      }, null, _parent));
      _push(`</div></button><button class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-4 md:translate-x-12 z-10 carousel-button" data-v-bd616e9a><div class="text-white/80 hover:text-white transition-colors" data-v-bd616e9a>`);
      _push(ssrRenderComponent(Icon, {
        name: "arrow-right-1",
        size: "2xl"
      }, null, _parent));
      _push(`</div></button><div class="relative" data-v-bd616e9a><div class="overflow-hidden" data-v-bd616e9a><div class="flex transition-transform duration-500" style="${ssrRenderStyle({ transform: `translateX(-${currentSlide.value * 100}%)` })}" data-v-bd616e9a><!--[-->`);
      ssrRenderList(__props.settings.slides, (slide) => {
        _push(`<div class="w-full flex-shrink-0" data-v-bd616e9a><div class="p-4 md:p-8 text-center" data-v-bd616e9a><img${ssrRenderAttr("src", slide.icon)}${ssrRenderAttr("alt", slide.title["en"])} loading="eager" class="w-16 h-16 md:w-24 md:h-24 mx-auto mb-4 md:mb-6" data-v-bd616e9a><h3 class="max-[400px]:text-[18px] text-[clamp(18px,2vw,28px)] font-bold text-white mb-2 md:mb-3" data-v-bd616e9a>${ssrInterpolate(slide.title[unref(currentLang)] ?? "")}</h3><p class="max-[400px]:text-[14px] text-white/60 text-[clamp(14px,18px,20px)]" data-v-bd616e9a>${ssrInterpolate(slide.description[unref(currentLang)] ?? "")}</p></div></div>`);
      });
      _push(`<!--]--></div></div></div></div></div></div></div></div></section>`);
    };
  }
};
const _sfc_setup$7 = _sfc_main$7.setup;
_sfc_main$7.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/Hero.vue");
  return _sfc_setup$7 ? _sfc_setup$7(props, ctx) : void 0;
};
const Hero = /* @__PURE__ */ _export_sfc(_sfc_main$7, [["__scopeId", "data-v-bd616e9a"]]);
const zIndex$4 = 9;
const element$4 = "#transaction-path";
const _sfc_main$6 = {
  __name: "TransactionPath",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    }
  },
  setup(__props, { expose: __expose }) {
    const gsap2 = inject("gsap");
    const lang = inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    let enterTimeline;
    let exitTimeline;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.fromTo(".content-holder-rotate-animate", { opacity: 0 }, { opacity: 1, duration: 0.4 }, 0);
      enterTimeline.fromTo(
        ".content-rotate-animate",
        { rotateX: 45, y: "20%" },
        { rotateX: 0, y: 0, duration: 0.8 },
        "<"
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      exitTimeline.to(".content-rotate-animate", { y: "-50%", scale: 0.9, duration: 1 });
      exitTimeline.to(".content-holder-rotate-animate", { y: "-30%", duration: 1 }, "<");
      exitTimeline.to("#transaction-path", { opacity: 0, duration: 0.3 }, ">-0.3");
      exitTimeline.set("#transaction-path", { zIndex: 0 }, ">");
      return exitTimeline;
    };
    __expose({ enterAnimations, exitAnimations, zIndex: zIndex$4, element: element$4 });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      if (!unref(isMobile)) {
        _push(`<section style="${ssrRenderStyle({ "top": "0 !important", "left": "0 !important", "right": "0 !important", "bottom": "0 !important" })}" id="transaction-path" class="min-h-screen z-[9] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[60px] animate-on-scroll overflow-hidden" data-v-96c3ff33><div style="${ssrRenderStyle({ "transform-origin": "bottom" })}" class="container h-full mx-auto px-4 relative content-holder-rotate-animate" data-v-96c3ff33><div class="absolute inset-0 rounded-[48px]" data-v-96c3ff33></div><div class="relative z-10 content-rotate-animate content-to-scale-down" data-v-96c3ff33><div class="max-w-4xl mx-auto text-center mb-[2vw] pt-[1vw]" data-v-96c3ff33><h2 class="text-[clamp(28px,3vw,48px)] font-bold text-[#1E1E1E] leading-[52px] mb-4" data-v-96c3ff33>${ssrInterpolate(__props.settings.section_title[unref(currentLang)] ?? "")}</h2><p class="text-[clamp(14px,1.3vw,18px)] text-[#1E1E1E]/80" data-v-96c3ff33>${ssrInterpolate(__props.settings.section_description[unref(currentLang)] ?? "")}</p><div class="flex justify-center mt-[1.2vw]" data-v-96c3ff33>`);
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("login", { tab: "register" }),
          class: "bg-[#22D15E] hover:bg-[#1bb850] text-white px-[clamp(12px,2vw,32px)] py-[clamp(10px,1.2vw,16px)] rounded-2xl font-bold text-lg transition-colors flex items-center gap-2"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a, _b, _c, _d, _e, _f;
            if (_push2) {
              _push2(`${ssrInterpolate((_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.transactionPath) == null ? void 0 : _c.getStarted)} `);
              _push2(ssrRenderComponent(Icon, {
                name: "arrow-right",
                size: "xl"
              }, null, _parent2, _scopeId));
            } else {
              return [
                createTextVNode(toDisplayString((_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.transactionPath) == null ? void 0 : _f.getStarted) + " ", 1),
                createVNode(Icon, {
                  name: "arrow-right",
                  size: "xl"
                })
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</div></div><div class="grid md:grid-cols-1 lg:grid-cols-5 gap-6 md:gap-0 max-w-[1240px] mx-auto px-4 mt-4 relative" style="${ssrRenderStyle({ "z-index": "99999999", "transform": "translateZ(0)" })}" data-v-96c3ff33><!--[-->`);
        ssrRenderList(__props.settings.boxes, (step, index) => {
          _push(`<div class="relative" data-v-96c3ff33><div class="${ssrRenderClass([
            index % 2 === 0 ? "bg-gradient-to-t from-[#DCEAE7] to-transparent" : "bg-gradient-to-b from-[#DCEAE7] to-transparent",
            "p-[2.5px] rounded-[36px]"
          ])}" data-v-96c3ff33><div class="max-h-[375px] min-h-[315px] bg-[#F4FFFC] backdrop-blur-md rounded-[34px] pb-2.5 px-[clamp(12px,24px,34px)] text-center flex flex-col justify-center items-center" data-v-96c3ff33><div class="w-24 h-24 flex items-center justify-center mx-auto" data-v-96c3ff33><img${ssrRenderAttr("src", step.icon)}${ssrRenderAttr("alt", step.title[unref(currentLang)])} loading="lazy" class="w-[clamp(46px,7vw,100%)]" data-v-96c3ff33></div><h3 class="text-[clamp(14px,1.3vw,18px)] h-[51px] font-bold text-[#1E1E1E] mb-2 line-clamp-2" data-v-96c3ff33>${ssrInterpolate(step.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/70 text-sm line-clamp-4 px-2" data-v-96c3ff33>${ssrInterpolate(step.description[unref(currentLang)] ?? "")}</p></div></div>`);
          if (index < __props.settings.boxes.length - 1) {
            _push(`<div class="md:hidden flex justify-center mt-4" data-v-96c3ff33><div class="w-8 h-8 rounded-full bg-[#22D15E] flex items-center justify-center" data-v-96c3ff33><svg width="30" height="29" viewBox="0 0 30 29" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-96c3ff33><mask id="mask0_2035_65671" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="30" height="29" data-v-96c3ff33><path d="M13.6865 19.7642C13.4543 19.6191 13.2392 19.4485 13.045 19.2555C11.0793 17.2338 9.45929 14.9028 8.24964 12.3556C7.99408 11.9335 7.86513 11.447 7.8781 10.9537C7.89108 10.4605 8.04544 9.98132 8.32283 9.57326C8.59721 9.28116 8.92723 9.04688 9.29347 8.88418C9.65972 8.72149 10.0548 8.63366 10.4555 8.62588C11.9577 8.41397 13.474 8.31836 14.991 8.33988C16.4601 8.33037 17.9284 8.41395 19.387 8.59013C19.9235 8.68572 20.4521 8.82119 20.9684 8.9954C21.3205 9.17744 21.6165 9.45184 21.8247 9.78921C22.0329 10.1266 22.1454 10.5142 22.1501 10.9106C22.1462 11.0898 21.8607 12.5224 21.6631 12.5227C20.4558 15.0111 18.8605 17.2918 16.9371 19.2794C16.5382 19.7287 15.9941 20.0235 15.3998 20.1122C14.8056 20.2008 14.1991 20.0776 13.6865 19.7642Z" fill="#717375" data-v-96c3ff33></path></mask><g mask="url(#mask0_2035_65671)" data-v-96c3ff33><rect width="28.6" height="28.6" transform="translate(29.3) rotate(90)" fill="white" data-v-96c3ff33></rect></g></svg></div></div>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div>`);
        });
        _push(`<!--]--></div></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(isMobile)) {
        _push(`<section id="transaction-path" class="relative w-full mt-[174px] z-[1]" data-v-96c3ff33><div class="w-full bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]" data-v-96c3ff33><div class="w-full flex flex-col items-center justify-center text-center gap-2.5" data-v-96c3ff33><span class="font-bold text-[26px] text-[#0C2828]" data-v-96c3ff33>${ssrInterpolate(__props.settings.section_title[unref(currentLang)] ?? "")}</span><span class="text-[#0C2828] text[15px] font-medium" data-v-96c3ff33>${ssrInterpolate(__props.settings.section_description[unref(currentLang)] ?? "")}</span></div><div class="mt-[35px] flex flex-col w-full gap-[18px]" data-v-96c3ff33><!--[-->`);
        ssrRenderList(__props.settings.boxes, (step, index) => {
          _push(`<div class="${ssrRenderClass(`relative ${index === __props.settings.boxes.length - 1 ? "z-[1]" : ""}`)}" data-v-96c3ff33><div class="${ssrRenderClass([
            index % 2 === 0 ? "bg-gradient-to-t from-[#DCEAE7] to-transparent" : "bg-gradient-to-b from-[#DCEAE7] to-transparent",
            "p-[2.5px] rounded-[36px]"
          ])}" data-v-96c3ff33><div class="h-[380px] px-[30px] bg-[#F4FFFC] backdrop-blur-md rounded-[34px] flex flex-col items-center justify-center text-center" data-v-96c3ff33><div class="w-24 h-24 flex items-center justify-center mx-auto mb-4" data-v-96c3ff33><img${ssrRenderAttr("src", step.icon)}${ssrRenderAttr("alt", step.title[unref(currentLang)])} loading="lazy" class="w-32 h-32" data-v-96c3ff33></div><h3 class="text-lg font-bold text-[#1E1E1E] mb-2 line-clamp-2" data-v-96c3ff33>${ssrInterpolate(step.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/70 text-sm line-clamp-3" data-v-96c3ff33>${ssrInterpolate(step.description[unref(currentLang)] ?? "")}</p></div></div></div>`);
        });
        _push(`<!--]--><img src="/images/landing/right-hand.svg" alt="Right Hand" loading="lazy" class="block absolute w-[500px] -bottom-[167px] -right-[82px] z-0" data-v-96c3ff33><div class="justify-center mt-16 hidden" data-v-96c3ff33>`);
        _push(ssrRenderComponent(unref(Link), {
          href: _ctx.route("login", { tab: "register" }),
          class: "bg-[#22D15E] hover:bg-[#1bb850] text-white px-8 py-4 rounded-2xl font-bold text-lg transition-colors flex items-center gap-2"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            var _a, _b, _c, _d, _e, _f;
            if (_push2) {
              _push2(`${ssrInterpolate((_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.transactionPath) == null ? void 0 : _c.getStarted)} `);
              _push2(ssrRenderComponent(Icon, {
                name: "arrow-right",
                size: "xl"
              }, null, _parent2, _scopeId));
            } else {
              return [
                createTextVNode(toDisplayString((_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.transactionPath) == null ? void 0 : _f.getStarted) + " ", 1),
                createVNode(Icon, {
                  name: "arrow-right",
                  size: "xl"
                })
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</div></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<img src="/images/landing/left-hand.svg" alt="Left Hand" loading="lazy" class="z-0 block absolute w-[500px] -rotate-[30deg] top-[50px] -left-[130px]" data-v-96c3ff33><!--]-->`);
    };
  }
};
const _sfc_setup$6 = _sfc_main$6.setup;
_sfc_main$6.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/TransactionPath.vue");
  return _sfc_setup$6 ? _sfc_setup$6(props, ctx) : void 0;
};
const TransactionPath = /* @__PURE__ */ _export_sfc(_sfc_main$6, [["__scopeId", "data-v-96c3ff33"]]);
const zIndex$3 = 8;
const element$3 = "#payment-methods";
const _sfc_main$5 = {
  __name: "PaymentMethods",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    }
  },
  setup(__props, { expose: __expose }) {
    const gsap2 = inject("gsap");
    inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    let enterTimeline;
    let exitTimeline;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.fromTo(".secure-icon-bg", { x: "50%" }, { x: 0, duration: 0.6 }, 0);
      enterTimeline.fromTo(
        ".secure-icon-heading, .secure-icon-desc",
        { y: "-30%", x: 30 },
        { y: 0, x: 0, duration: 0.6 },
        0.1
      );
      enterTimeline.fromTo(
        ".payment-method-box1, .payment-method-box2, .payment-method-box3",
        { x: "30%" },
        { x: 0, duration: 0.6 },
        0.2
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      exitTimeline.to(
        ".payment-method-box1, .payment-method-box2, .payment-method-box3",
        { y: "-50%", scale: 0.9, duration: 1 },
        0
      );
      exitTimeline.to(
        ".secure-icon-heading, .secure-icon-desc, .secure-icon-bg",
        { x: "-30%", duration: 1 },
        0
      );
      exitTimeline.set("#payment-methods", { zIndex: 0 }, ">");
      return exitTimeline;
    };
    __expose({ enterAnimations, exitAnimations, zIndex: zIndex$3, element: element$3 });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      if (!unref(isMobile)) {
        _push(`<section style="${ssrRenderStyle({ "top": "0 !important", "left": "0 !important", "right": "0 !important", "bottom": "0 !important" })}" id="payment-methods" class="min-h-screen z-[8] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-12 md:pb-20 md:pt-[120px] animate-on-scroll overflow-hidden"><div class="container h-full mx-auto relative flex justify-center"><div class="flex flex-col lg:flex-row items-start gap-8 w-[75%]"><div class="ok-hand fixed left-[64px] w-full md:w-[300px] md:flex-shrink-0"><img src="/images/landing/ok-hand.svg" loading="lazy" alt="OK Hand" class="w-[300px] md:w-[500px] mx-auto md:mx-0 md:absolute md:-left-16 md:-top-[100px] z-20"></div><span class="connector-line fixed w-full h-full top-[205px] -left-[90px] -z-[1]"><svg width="1700" height="464" viewBox="0 0 1700 464" fill="none" xmlns="http://www.w3.org/2000/svg"><foreignObject x="-34" y="-34" width="1867.28" height="531.968"><div xmlns="http://www.w3.org/1999/xhtml" style="${ssrRenderStyle({ "height": "100%", "width": "100%" })}"></div></foreignObject><path data-figma-bg-blur-radius="34" d="M1799.28 2.5L1567.81 2.5C1457.35 2.5 1367.81 92.0431 1367.81 202.5V276.339C1367.81 378.583 1284.93 461.468 1182.68 461.468H1171.4C1075.39 461.468 997.553 383.632 997.553 287.616C997.553 191.601 919.717 113.765 823.701 113.765H0" stroke="url(#paint0_linear_1823_63956)" stroke-width="5" stroke-dasharray="8 8"></path><defs><linearGradient id="paint0_linear_1823_63956" x1="0" y1="231.984" x2="1799.28" y2="231.984" gradientUnits="userSpaceOnUse"><stop stop-color="#1DE8B5" stop-opacity="0.25"></stop><stop offset="0.499603" stop-color="#1DE8B5"></stop><stop offset="1" stop-color="#1DE8B5" stop-opacity="0.25"></stop></linearGradient></defs></svg></span><div class="relative w-full lg:w-[clamp(150px,23vw,400px)] md:flex-shrink-0"><div class="secure-icon-bg absolute inset-0 border-2 border-[#0E332E/12] backdrop-blur-md bg-gradient-to-b from-[#96FFE1D9]/85 via-white/20 via-60% to-white/20 rounded-[48px]"></div><div class="relative z-10 py-[clamp(12px,1.5vw,48px)] px-[clamp(14px,1.5vw,48px)] flex flex-col justify-center"><div class="secure-icon w-[clamp(120px,14vw,100%)] mx-auto h-auto"><img${ssrRenderAttr("src", __props.settings.main_card.icon)} alt="Connecting Line" class="w-full h-full object-contain"></div><h2 class="secure-icon-heading text-[clamp(20px,2vw,36px)] font-bold text-[#1E1E1E] mb-4 leading-[1.2]">${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</h2><p class="secure-icon-desc text-[clamp(14px,17px,20px)] text-[#121212]/70 pb-6">${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="flex-1 mt-8 md:mt-0"><div class="grid grid-cols-1 md:grid-cols-2 gap-7 relative z-10"><div class="payment-method-box1 relative md:ml-14 h-auto w-[clamp(200px,17vw,250px)] bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to top, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-[clamp(16px,2vw,36px)] px-[clamp(18px,1.75vw,34px)]"><div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto"><img${ssrRenderAttr("src", __props.settings.top_card.icon)} alt="Visa/Mastercard" class="w-full h-full object-contain"></div><h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.top_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.top_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="payment-method-box2 relative ml-auto mt-auto h-auto w-[clamp(200px,17vw,250px)] bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to top, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-[clamp(16px,2vw,36px)] px-[clamp(18px,1.75vw,34px)]"><div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto"><img${ssrRenderAttr("src", __props.settings.middle_card.icon)} alt="Payment By Invoice" class="w-full max-h-[80px] object-contain"></div><h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.middle_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.middle_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="payment-method-box3 relative col-span-2 mx-auto w-[clamp(200px,17vw,250px)] min-h-[170px] h-[15vw] bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden" style="${ssrRenderStyle({ "width": "calc(38% - 1rem)" })}"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to bottom, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-[clamp(12px,1.5vw,32px)] px-[clamp(14px,1.75vw,32px)]"><div class="w-[clamp(100px,8vw,128px)] mb-2.5 mx-auto"><img${ssrRenderAttr("src", __props.settings.bottom_card.icon)} alt="Online Banking" class="w-full h-full object-contain"></div><h3 class="text-[clamp(16px,1.4vw,20px)] font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.bottom_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[clamp(14px,1.15vw,16px)] text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.bottom_card.description[unref(currentLang)] ?? "")}</p></div></div></div></div></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(isMobile)) {
        _push(`<section id="payment-methods" class="relative w-full mt-[320px] z-[1]"><div class="w-full z-[1] relative bg-gradient-to-t from-[rgba(255,255,255,0.21)] to-[rgba(150,255,225,0.85)] rounded-tl-[100px] rounded-tr-[100px] flex flex-col px-2.5 pt-[62px]"><div class="flex items-center justify-center"><img src="/images/landing/payment-methods/password.svg" alt="Connecting Line" class="w-full h-full object-contain"></div><div class="flex flex-col gap-2.5 text-center mb-[43px]"><h2 class="text-[26px] font-bold text-[#0C2828]">${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</h2><span class="text-[15px] font-medium text-[#0C2828]">${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</span></div><div class="flex flex-col gap-[35px]"><div class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to top, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full"><div class="w-32 h-32 mb-6 mx-auto"><img${ssrRenderAttr("src", __props.settings.top_card.icon)} alt="Visa/Mastercard" class="w-full h-full object-contain"></div><h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.top_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.top_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to top, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full"><div class="w-32 h-32 mb-6 mx-auto"><img${ssrRenderAttr("src", __props.settings.middle_card.icon)} alt="Payment By Invoice" class="w-full h-full object-contain"></div><h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.middle_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.middle_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="relative h-[324px] w-full bg-white/50 backdrop-blur-[3px] rounded-[40px] overflow-hidden"><div class="absolute inset-0 z-20 pointer-events-none rounded-[40px]" style="${ssrRenderStyle({ "padding": "2.5px", "background": "linear-gradient(to bottom, #DFEEEB, transparent)", "-webkit-mask": "linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0)", "-webkit-mask-composite": "xor", "mask-composite": "exclude" })}"></div><div class="relative z-10 text-center py-8 px-11 flex items-center justify-center flex-col h-full"><div class="w-32 h-32 mb-6 mx-auto"><img${ssrRenderAttr("src", __props.settings.bottom_card.icon)} alt="Online Banking" class="w-full h-full object-contain"></div><h3 class="text-2xl font-bold text-[#1E1E1E] mb-3">${ssrInterpolate(__props.settings.bottom_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/70">${ssrInterpolate(__props.settings.bottom_card.description[unref(currentLang)] ?? "")}</p></div></div></div></div><img src="/images/landing/mobile-ok-hand.webp" loading="lazy" alt="OK Hand" class="absolute z-0 -top-[250px] -left-[16px]"></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
};
const _sfc_setup$5 = _sfc_main$5.setup;
_sfc_main$5.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/PaymentMethods.vue");
  return _sfc_setup$5 ? _sfc_setup$5(props, ctx) : void 0;
};
const zIndex$2 = 7;
const element$2 = "#features";
const _sfc_main$4 = {
  __name: "Features",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    }
  },
  setup(__props, { expose: __expose }) {
    const gsap2 = inject("gsap");
    const lang = inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    let enterTimeline;
    let exitTimeline;
    let topChat;
    let bottomChat;
    let deposit;
    let withdraw;
    let wallet;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.set("#features", { opacity: 1, zIndex: 7 }, 0);
      enterTimeline.fromTo(
        ".chat-box-wrapper, .wallet-box-wrapper, .connector-line-wrapper",
        { y: "20%" },
        { y: 0, duration: 1 },
        0
      );
      enterTimeline.fromTo(
        ".features-box-wrapper",
        { x: "-30%" },
        {
          x: 0,
          duration: 1,
          onComplete: () => {
            topChat.play();
            bottomChat.play();
            wallet.play();
            withdraw.play();
            deposit.play();
          },
          onReverseComplete: () => {
            topChat.pause();
            bottomChat.pause();
            wallet.pause();
            withdraw.pause();
            deposit.pause();
          }
        },
        0.1
      );
      enterTimeline.fromTo(
        ".right-hand-animate-right",
        { x: "30%" },
        { x: 0, duration: 1 },
        0.1
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      exitTimeline.to(
        ".wallet-box-wrapper, .connector-line-wrapper, .chat-box-wrapper",
        {
          y: "-30%",
          duration: 1,
          onStart: () => {
            topChat.pause();
            bottomChat.pause();
            wallet.pause();
            withdraw.pause();
            deposit.pause();
          },
          onReverseComplete: () => {
            topChat.play();
            bottomChat.play();
            wallet.play();
            withdraw.play();
            deposit.play();
          }
        },
        0
      );
      exitTimeline.to(
        ".features-box-wrapper",
        { x: "-30%", duration: 1 },
        0
      );
      exitTimeline.to(
        ".right-hand-animate-right",
        { x: "30%", duration: 1 },
        0
      );
      exitTimeline.set("#features", { zIndex: 0 }, 0);
      return exitTimeline;
    };
    onMounted(() => {
      topChat = gsap2.to(
        ".chat-1",
        {
          rotate: 3,
          y: 3,
          repeat: -1,
          immediateRender: false,
          duration: 5,
          ease: "none",
          paused: true,
          yoyo: true
        }
      );
      bottomChat = gsap2.to(
        ".chat-2",
        {
          rotate: -3,
          y: -3,
          repeat: -1,
          ease: "none",
          immediateRender: false,
          duration: 5,
          paused: true,
          yoyo: true
        }
      );
      wallet = gsap2.to(
        ".wallet-animation",
        {
          y: 5,
          rotate: -3,
          repeat: -1,
          ease: "none",
          immediateRender: false,
          duration: 5,
          paused: true,
          yoyo: true
        }
      );
      withdraw = gsap2.to(
        ".withdraw-animation",
        {
          y: 5,
          rotate: -3,
          x: 10,
          repeat: -1,
          ease: "none",
          immediateRender: false,
          duration: 5,
          paused: true,
          yoyo: true
        }
      );
      deposit = gsap2.to(
        ".deposit-animation",
        {
          y: 5,
          rotate: 6,
          x: -5,
          repeat: -1,
          ease: "none",
          immediateRender: false,
          duration: 5,
          paused: true,
          yoyo: true
        }
      );
    });
    __expose({ enterAnimations, exitAnimations, zIndex: zIndex$2, element: element$2 });
    return (_ctx, _push, _parent, _attrs) => {
      var _a, _b, _c, _d, _e, _f, _g, _h, _i, _j, _k, _l, _m, _n, _o, _p, _q, _r;
      _push(`<!--[-->`);
      if (!unref(isMobile)) {
        _push(`<section style="${ssrRenderStyle({ "top": "0 !important", "left": "0 !important", "right": "0 !important", "bottom": "0 !important" })}" id="features" class="min-h-screen z-[7] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden" data-v-99ad06ec><div class="container mx-auto px-4 relative" data-v-99ad06ec><div class="relative flex justify-between gap-[clamp(12px,3.5vw,48px)] z-10" data-v-99ad06ec><div class="connector-line-wrapper absolute -z-[1] left-[151px] right-0" data-v-99ad06ec><svg width="838" height="926" viewBox="0 0 838 926" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-99ad06ec><path d="M1.86206 925.37V102.312C1.86206 47.0831 46.6336 2.31152 101.862 2.31152H408.801C464.03 2.31152 508.801 47.083 508.801 102.312V300.267C508.801 355.496 553.573 400.267 608.801 400.267H837.404" stroke="#1DE8B5" stroke-width="3" stroke-dasharray="8 8" data-v-99ad06ec></path></svg></div><div class="flex gap-[clamp(10px,5vw,70px)]" data-v-99ad06ec><div class="chat-box-wrapper flex w-[clamp(180px,23vw,390px)] md:col-span-4 md:mt-16" data-v-99ad06ec><div class="bg-gradient-to-b mt-auto shadows-md from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#D8ECE7]/80 relative" data-v-99ad06ec><div class="chat-1 flex items-center gap-4 mb-2" data-v-99ad06ec><img src="https://i.pravatar.cc/150?img=1" alt="User" loading="lazy" class="w-8 h-8 rounded-full" data-v-99ad06ec><span class="text-[#1E1E1E] font-semibold" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user1_name[unref(currentLang)] ?? "")}</span></div><div class="${ssrRenderClass(`chat-1 bg-[#22D15E] ${unref(currentLang) === "ru" ? "text-[clamp(12px,1vw,16px)]" : "text-[clamp(12px,1.1vw,16px)]"} transform -rotate-2 flex items-center justify-between text-white p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%]`)}" data-v-99ad06ec><span data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user1_message[unref(currentLang)] ?? "")}</span><span class="text-sm ml-auto" data-v-99ad06ec>16:50</span></div><div class="chat-2 flex items-center gap-4 mb-2 justify-end" data-v-99ad06ec><span class="text-[#1E1E1E] font-semibold" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user2_name[unref(currentLang)] ?? "")}</span><img src="https://i.pravatar.cc/150?img=2" alt="User" loading="lazy" class="w-8 h-8 rounded-full" data-v-99ad06ec></div><div class="chat-2 bg-white transform rotate-2 text-[clamp(12px,1.1vw,16px)] flex items-center justify-between text-[#1E1E1E] p-[clamp(10px,1vw,16px)] rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10" data-v-99ad06ec><span data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user2_message[unref(currentLang)] ?? "")}</span><span class="text-sm ml-auto" data-v-99ad06ec>16:50</span></div><h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mt-[clamp(10px,1vw,32px)] mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.title[unref(currentLang)] ?? "")}</h3><p class="${ssrRenderClass(`text-[#1E1E1E]/60 ${unref(currentLang) === "ru" ? "text-[clamp(12px,1vw,16px)]" : "text-[clamp(12px,1.1vw,16px)]"}`)}" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.description[unref(currentLang)] ?? "")}</p></div></div><div class="wallet-box-wrapper w-[clamp(180px,23vw,390px)] flex flex-col items-center justify-center md:col-span-4" data-v-99ad06ec><div class="bg-gradient-to-t from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm backdrop-blur-md rounded-[32px] p-[clamp(12px,1.3vw,24px)] text-center border-2 border-[#D8ECE7]/80 relative" data-v-99ad06ec><div class="wallet-animation bg-white transform rotate-2 rounded-2xl p-[clamp(12px,1.5vw,20px)] flex flex-col items-center justify-center mb-2" data-v-99ad06ec><div class="text-[clamp(24px,2.2vw,48px)] font-bold text-[#1E1E1E] mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.fund_value)}</div><div class="flex items-center gap-2 text-black mb-2" data-v-99ad06ec>`);
        _push(ssrRenderComponent(Icon, { name: "Wallet" }, null, _parent));
        _push(` ${ssrInterpolate((_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.features) == null ? void 0 : _c.availableFunds)}</div></div><div class="flex items-center gap-4 mb-8" data-v-99ad06ec><div class="withdraw-animation flex-1 transform rotate-2 text-[clamp(12px,1.1vw,16px)] text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold" data-v-99ad06ec> ↑ ${ssrInterpolate((_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.features) == null ? void 0 : _f.walletWithdraw)}</div><div class="deposit-animation flex-1 transform text-[clamp(12px,1.1vw,16px)] -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold" data-v-99ad06ec>${ssrInterpolate((_i = (_h = (_g = unref(lang)) == null ? void 0 : _g.landing) == null ? void 0 : _h.features) == null ? void 0 : _i.walletDeposit)} ↓ </div></div><h3 class="text-[clamp(32px,3vw,60px)] font-bold text-[#1E1E1E] mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.title[unref(currentLang)] ?? "")}</h3><p class="${ssrRenderClass(`text-[#1E1E1E]/60 ${unref(currentLang) === "ru" ? "text-[clamp(12px,1vw,16px)]" : "text-[clamp(12px,1.1vw,16px)]"}`)}" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.description[unref(currentLang)] ?? "")}</p></div></div></div><div class="features-box-wrapper w-[37%] shrink relative md:col-span-4" data-v-99ad06ec><div class="bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm backdrop-blur-md border-2 border-[#D8ECE7]/80 rounded-full aspect-square p-12 relative flex flex-col items-center justify-start" data-v-99ad06ec><div class="w-1/2 h-auto mb-[-10px]" data-v-99ad06ec><img${ssrRenderAttr("src", __props.settings.main_card.icon)} alt="Features Icon" loading="lazy" class="w-full h-full object-contain" data-v-99ad06ec></div><span class="text-[60px] font-bold text-[#1E1E1E]" data-v-99ad06ec>${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</span><p class="text-[#1E1E1E]/60 text-center text-[14px] font-medium" data-v-99ad06ec>${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</p></div></div></div></div><div class="relative" data-v-99ad06ec><img src="/images/landing/right-hand.svg" alt="Right Hand" loading="lazy" style="${ssrRenderStyle({ "bottom": "calc(-23vw - -15vw)" })}" class="features-right-hand absolute right-hand-animate-right transform translate-x-[100%] w-[31vw] -right-[35px] -z-[1]" data-v-99ad06ec></div></section>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(isMobile)) {
        _push(`<section id="features" class="relative w-full mt-[60px] z-[1]" data-v-99ad06ec><div class="relative" data-v-99ad06ec><div class="w-full mb-[100px] bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 shadow-sm items-center justify-center text-center rounded-full border border-solid border-[#00FFB73D] z-[1] relative flex flex-col px-2.5 pt-[28px]" data-v-99ad06ec><span class="flex items-center justify-center" data-v-99ad06ec><img${ssrRenderAttr("src", __props.settings.main_card.icon)} alt="Features Icon" loading="lazy" class="w-[177px] object-contain" data-v-99ad06ec></span><div class="flex flex-col text-center gap-2.5 px-[30px] pb-[62px]" data-v-99ad06ec><span class="text-[26px] font-bold text-[#0C2828]" data-v-99ad06ec>${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</span><span class="text-[15px] font-medium text-[#0C2828]" data-v-99ad06ec>${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</span></div></div><img src="/images/landing/right-hand.svg" alt="Right Hand" loading="lazy" class="block absolute w-[500px] -z-[1] -bottom-[170px] -right-[82px]" data-v-99ad06ec></div><div class="relative flex flex-col w-full gap-8" data-v-99ad06ec><div class="bg-gradient-to-b from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] py-10 px-7 text-center border-2 border-[#D8ECE7]/80 relative" data-v-99ad06ec><div class="chat-1 flex items-center gap-4 mb-2" data-v-99ad06ec><img src="https://i.pravatar.cc/150?img=1" alt="User" loading="lazy" class="w-8 h-8 rounded-full" data-v-99ad06ec><span class="text-[#1E1E1E] font-semibold" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user1_name[unref(currentLang)] ?? "")}</span></div><div class="chat-1 bg-[#22D15E] transform -rotate-2 flex items-center justify-between text-white p-4 rounded-2xl mb-4 max-w-[80%]" data-v-99ad06ec><span data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user1_message[unref(currentLang)] ?? "")}</span><span class="text-sm ml-auto" data-v-99ad06ec>16:50</span></div><div class="chat-2 flex items-center gap-4 mb-2 justify-end" data-v-99ad06ec><span class="text-[#1E1E1E] font-semibold" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user2_name[unref(currentLang)] ?? "")}</span><img src="https://i.pravatar.cc/150?img=2" alt="User" loading="lazy" class="w-8 h-8 rounded-full" data-v-99ad06ec></div><div class="chat-2 bg-white transform rotate-2 flex items-center justify-between text-[#1E1E1E] p-4 rounded-2xl mb-4 max-w-[80%] ml-auto border border-[#1E1E1E]/10" data-v-99ad06ec><span data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.user2_message[unref(currentLang)] ?? "")}</span><span class="text-sm ml-auto" data-v-99ad06ec>16:50</span></div><h3 class="text-5xl font-bold text-[#1E1E1E] mt-8 mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/60" data-v-99ad06ec>${ssrInterpolate(__props.settings.chat_card.description[unref(currentLang)] ?? "")}</p></div><div class="bg-gradient-to-t from-[#26FFC3]/40 via-white/30 via-75% to-white/0 backdrop-blur-md rounded-[32px] py-10 px-7 text-center border-2 border-[#D8ECE7]/80 relative" data-v-99ad06ec><div class="wallet-animation bg-white transform rotate-2 rounded-2xl p-4 flex flex-col items-center justify-center mb-2" data-v-99ad06ec><div class="text-5xl font-bold text-[#1E1E1E] mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.fund_value)}</div><div class="flex items-center gap-2 text-black mb-2" data-v-99ad06ec>`);
        _push(ssrRenderComponent(Icon, { name: "Wallet" }, null, _parent));
        _push(` ${ssrInterpolate((_l = (_k = (_j = unref(lang)) == null ? void 0 : _j.landing) == null ? void 0 : _k.features) == null ? void 0 : _l.availableFunds)}</div></div><div class="flex items-center gap-4 mb-8" data-v-99ad06ec><div class="withdraw-animation flex-1 transform rotate-2 text-[#FF4747] bg-white rounded-xl py-3 px-6 font-semibold" data-v-99ad06ec> ↑ ${ssrInterpolate((_o = (_n = (_m = unref(lang)) == null ? void 0 : _m.landing) == null ? void 0 : _n.features) == null ? void 0 : _o.walletWithdraw)}</div><div class="deposit-animation flex-1 transform -rotate-3 bg-[#22D15E] text-white rounded-xl py-3 px-6 font-semibold" data-v-99ad06ec>${ssrInterpolate((_r = (_q = (_p = unref(lang)) == null ? void 0 : _p.landing) == null ? void 0 : _q.features) == null ? void 0 : _r.walletDeposit)} ↓ </div></div><h3 class="text-5xl font-bold text-[#1E1E1E] mb-4" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.title[unref(currentLang)] ?? "")}</h3><p class="text-[#1E1E1E]/60" data-v-99ad06ec>${ssrInterpolate(__props.settings.wallet_card.description[unref(currentLang)] ?? "")}</p></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
};
const _sfc_setup$4 = _sfc_main$4.setup;
_sfc_main$4.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/Features.vue");
  return _sfc_setup$4 ? _sfc_setup$4(props, ctx) : void 0;
};
const Features = /* @__PURE__ */ _export_sfc(_sfc_main$4, [["__scopeId", "data-v-99ad06ec"]]);
const zIndex$1 = 6;
const element$1 = "#faq";
const _sfc_main$3 = {
  __name: "Faq",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    }
  },
  emits: ["faqToggle"],
  setup(__props, { expose: __expose, emit: __emit }) {
    const gsap2 = inject("gsap");
    inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    const emit = __emit;
    const props = __props;
    props.settings.faqs.forEach((faq) => {
      faq.isOpen = false;
    });
    let enterTimeline;
    let exitTimeline;
    let bottomHandShake;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.set("#faq", { opacity: 1, zIndex: 6 }, 0);
      enterTimeline.fromTo(
        ".faq-questions",
        { y: "20%" },
        { y: 0, duration: 1 },
        0
      );
      enterTimeline.fromTo(
        ".faq-title-animate",
        { x: 20 },
        { x: 0, duration: 1 },
        0.1
      );
      enterTimeline.fromTo(
        ".faq-desc-animate",
        { x: 20, y: 10 },
        { x: 0, y: 0, duration: 1 },
        0.1
      );
      enterTimeline.fromTo(
        ".bottom-hand-animate",
        { y: "100%" },
        {
          y: 0,
          duration: 1,
          onComplete: () => {
            bottomHandShake.play();
          },
          onReverseComplete: () => {
            bottomHandShake.pause();
          }
        },
        0.1
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      exitTimeline.set("#faq", { zIndex: 0 }, 0);
      exitTimeline.to(
        ".bottom-hand-animate, .faq-questions",
        {
          y: "-30%",
          duration: 1,
          onStart: () => {
            bottomHandShake.pause();
          },
          onReverseComplete: () => {
            bottomHandShake.play();
          }
        },
        0
      );
      return exitTimeline;
    };
    const isImage = (url) => {
      return /\.(jpeg|jpg|gif|png|webp|svg)$/i.test(url);
    };
    const isVideo = (url) => {
      return /\.(mp4|webm|ogg|mov|avi|mkv)$/i.test(url);
    };
    ref(null);
    const ps = ref(null);
    onMounted(() => {
      gsap2.set(".bottom-hand-animate", { scale: 0.7 });
      bottomHandShake = gsap2.to(
        ".bottom-hand-animate",
        {
          rotate: 8,
          repeat: -1,
          immediateRender: false,
          duration: 5,
          ease: "none",
          paused: true,
          yoyo: true
        }
      );
    });
    __expose({ enterAnimations, exitAnimations, zIndex: zIndex$1, element: element$1 });
    const videoPlayer = ref(null);
    watch(currentLang, async (newFile, oldFile) => {
      if (videoPlayer.value) {
        videoPlayer.value.pause();
        videoPlayer.value.currentTime = 0;
        await nextTick();
        videoPlayer.value.load();
      }
    });
    const scrollbarOptions = {
      wheelSpeed: 1,
      wheelPropagation: false,
      minScrollbarLength: 20,
      suppressScrollX: true
    };
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      if (!unref(isMobile)) {
        _push(`<section style="${ssrRenderStyle({ "top": "0 !important", "left": "0 !important", "right": "0 !important", "bottom": "0 !important" })}" id="faq" class="min-h-screen z-[6] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5] py-16 md:py-32 animate-on-scroll overflow-hidden" data-v-188179ad><div class="container h-full mx-auto px-4 z-10" data-v-188179ad><div class="max-w-[1100px] mx-auto grid grid-cols-1 md:grid-cols-12 gap-8" data-v-188179ad><div class="md:col-span-5" data-v-188179ad><div class="left-side-animate shadow-sm bg-gradient-to-b from-[#96FFE1D9]/85 via-white/20 via-60% to-white/20 backdrop-blur-md rounded-[48px] p-3 h-full" data-v-188179ad><div class="rounded-[32px] w-full h-1/2 overflow-hidden mb-2 aspect-[4/3]" data-v-188179ad>`);
        if (isImage(__props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])) {
          _push(`<img${ssrRenderAttr("src", __props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])} alt="Low Transaction Fees" loading="lazy" class="w-full h-full object-cover" data-v-188179ad>`);
        } else if (isVideo(__props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])) {
          _push(`<video width="640" height="360" controls data-v-188179ad><source${ssrRenderAttr("src", __props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])} type="video/mp4" data-v-188179ad> Your browser does not support the video tag. </video>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</div><div class="flex flex-col gap-4 justify-center items-center text-center" data-v-188179ad><h2 class="faq-title-animate text-3xl font-bold text-[#1E1E1E] mb-0" data-v-188179ad>${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</h2><p class="faq-desc-animate text-[#1E1E1E]/70 text-md px-4" data-v-188179ad>${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</p></div></div></div><div class="faq-questions gradient-border-container relative md:col-span-7 h-[clamp(70vh,6vw,100vh)] bg-gradient-to-b from-[#fff] to-transparent backdrop-blur-md rounded-[48px] p-8 md:p-12" data-v-188179ad><div class="gradient-border-mask gradient-border--top-to-bottom" data-v-188179ad></div><h2 class="text-2xl md:text-3xl font-bold text-[#1E1E1E] mb-4" data-v-188179ad>${ssrInterpolate(__props.settings.faq.title[unref(currentLang)] ?? "")}</h2><p class="text-base md:text-lg text-[#1E1E1E]/70 mb-8 md:mb-12" data-v-188179ad>${ssrInterpolate(__props.settings.faq.subtitle[unref(currentLang)] ?? "")}</p>`);
        _push(ssrRenderComponent(unref(PerfectScrollbar), {
          ref_key: "ps",
          ref: ps,
          options: scrollbarOptions,
          class: "space-y-6 h-[85%] pr-[25px]"
        }, {
          default: withCtx((_2, _push2, _parent2, _scopeId) => {
            if (_push2) {
              _push2(`<!--[-->`);
              ssrRenderList(__props.settings.faqs, (faq) => {
                _push2(`<div class="border-b border-[#1E1E1E]/10 pb-6" data-v-188179ad${_scopeId}><button class="w-full flex items-center justify-between text-left group" data-v-188179ad${_scopeId}><span class="text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors" data-v-188179ad${_scopeId}>${ssrInterpolate(faq.question[unref(currentLang)] ?? "")}</span><div class="${ssrRenderClass(`${faq.isOpen ? "" : "rotate-180"} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`)}" data-v-188179ad${_scopeId}><svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-188179ad${_scopeId}><path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-v-188179ad${_scopeId}></path></svg></div></button>`);
                if (faq.isOpen) {
                  _push2(`<div class="mt-4 text-[#1E1E1E]/70 transition-all" data-v-188179ad${_scopeId}>${ssrInterpolate(faq.answer[unref(currentLang)] ?? "")}</div>`);
                } else {
                  _push2(`<!---->`);
                }
                _push2(`</div>`);
              });
              _push2(`<!--]-->`);
            } else {
              return [
                (openBlock(true), createBlock(Fragment, null, renderList(__props.settings.faqs, (faq) => {
                  return openBlock(), createBlock("div", {
                    key: faq.id,
                    class: "border-b border-[#1E1E1E]/10 pb-6"
                  }, [
                    createVNode("button", {
                      onClick: ($event) => emit("toggleFaq", faq),
                      class: "w-full flex items-center justify-between text-left group"
                    }, [
                      createVNode("span", { class: "text-xl font-semibold text-[#1E1E1E] group-hover:text-[#22D15E] transition-colors" }, toDisplayString(faq.question[unref(currentLang)] ?? ""), 1),
                      createVNode("div", {
                        class: `${faq.isOpen ? "" : "rotate-180"} transition-transform w-6 h-6 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`
                      }, [
                        (openBlock(), createBlock("svg", {
                          width: "25",
                          height: "25",
                          viewBox: "0 0 25 25",
                          fill: "none",
                          xmlns: "http://www.w3.org/2000/svg"
                        }, [
                          createVNode("path", {
                            d: "M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369",
                            stroke: "#202020",
                            "stroke-width": "1.5",
                            "stroke-linecap": "round",
                            "stroke-linejoin": "round"
                          })
                        ]))
                      ], 2)
                    ], 8, ["onClick"]),
                    faq.isOpen ? (openBlock(), createBlock("div", {
                      key: 0,
                      class: "mt-4 text-[#1E1E1E]/70 transition-all"
                    }, toDisplayString(faq.answer[unref(currentLang)] ?? ""), 1)) : createCommentVNode("", true)
                  ]);
                }), 128))
              ];
            }
          }),
          _: 1
        }, _parent));
        _push(`</div><img alt="bottom-hand" src="/images/landing/bottom-hand.png" loading="lazy" class="bottom-hand-animate absolute z-[1] -bottom-[40px] -left-[120px]" data-v-188179ad></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(isMobile)) {
        _push(`<section id="faq" class="relative w-full mt-[60px] z-[1]" data-v-188179ad><div class="relative rounded-[50px] z-[1] flex px-2.5 py-3.5 flex-col items-center backdrop-blur-md justify-center w-full text-center gap-4 bg-gradient-to-t from-[#c5ffef5c] to-[#51FFE2]" data-v-188179ad><span class="flex items-center justify-center w-full rounded-[50px]" data-v-188179ad>`);
        if (isImage(__props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])) {
          _push(`<img${ssrRenderAttr("src", __props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])} alt="Low Transaction Fees" loading="lazy" class="w-full h-full object-cover" data-v-188179ad>`);
        } else if (isVideo(__props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])) {
          _push(`<video width="640" height="360" controls data-v-188179ad><source${ssrRenderAttr("src", __props.settings.main_card.file[unref(currentLang)] ?? __props.settings.main_card.file["en"])} type="video/mp4" data-v-188179ad> Your browser does not support the video tag. </video>`);
        } else {
          _push(`<!---->`);
        }
        _push(`</span><div class="flex flex-col items-center w-full text-center" data-v-188179ad><h2 class="text-[26px] font-bold text-[#0C2828]" data-v-188179ad>${ssrInterpolate(__props.settings.main_card.title[unref(currentLang)] ?? "")}</h2><span class="text-[#0C2828] text-[15px] font-medium" data-v-188179ad>${ssrInterpolate(__props.settings.main_card.description[unref(currentLang)] ?? "")}</span></div></div><div class="bg-gradient-to-t from-white/20 text-center rounded-[50px] relative mt-[300px] to-[rgba(38,255,219)]/10 flex flex-col items-center justify-center px-[15px] pt-[51px] pb-[34px] rounded-[50px" data-v-188179ad><img src="/images/landing/bottom-hand.png" loading="lazy" alt="bottom-hand" class="absolute bottom-[100%] -left-[98px]" data-v-188179ad><h2 class="text-[26px] font-bold text-[#0C2828]" data-v-188179ad>${ssrInterpolate(__props.settings.faq.title[unref(currentLang)] ?? "")}</h2><span class="text-[18px] text-black font-normal" data-v-188179ad>${ssrInterpolate(__props.settings.faq.subtitle[unref(currentLang)] ?? "")}</span><div class="p-[30px]" data-v-188179ad><!--[-->`);
        ssrRenderList(__props.settings.faqs, (faq) => {
          _push(`<div class="border-b border-[#1E1E1E]/10 py-[15px]" data-v-188179ad><div class="w-full flex items-start justify-between text-left group" data-v-188179ad><span class="text-[18px] font-bold text-[#202020] group-hover:text-[#22D15E] transition-colors" data-v-188179ad>${ssrInterpolate(faq.question[unref(currentLang)] ?? "")}</span><div class="${ssrRenderClass(`${faq.isOpen ? "" : "rotate-180"} transition-transform w-5 h-5 flex items-center justify-center rounded-full group-hover:bg-[#22D15E] transition-colors`)}" data-v-188179ad><svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-188179ad><path d="M5.5 15.8369C5.5 15.8369 9.644 8.83691 12.5 8.83691C15.355 8.83691 19.5 15.8369 19.5 15.8369" stroke="#202020" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-v-188179ad></path></svg></div></div>`);
          if (faq.isOpen) {
            _push(`<div class="mt-[13px] text-[15px] text-left font-normal text-black transition-all" data-v-188179ad>${ssrInterpolate(faq.answer[unref(currentLang)] ?? "")}</div>`);
          } else {
            _push(`<!---->`);
          }
          _push(`</div>`);
        });
        _push(`<!--]--></div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
};
const _sfc_setup$3 = _sfc_main$3.setup;
_sfc_main$3.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/Faq.vue");
  return _sfc_setup$3 ? _sfc_setup$3(props, ctx) : void 0;
};
const Faq = /* @__PURE__ */ _export_sfc(_sfc_main$3, [["__scopeId", "data-v-188179ad"]]);
const zIndex = 5;
const element = "#final";
const _sfc_main$2 = {
  __name: "Final",
  __ssrInlineRender: true,
  props: {
    settings: {
      type: Object,
      required: true
    },
    footerPages: {
      type: Object,
      required: true
    },
    footerSettings: {
      type: Object,
      required: true
    }
  },
  setup(__props, { expose: __expose }) {
    const gsap2 = inject("gsap");
    const lang = inject("lang");
    const isMobile = inject("isMobile");
    const currentLang = inject("currentLanguage");
    const props = __props;
    ref("");
    const sendButtonText = ref("Send");
    ref("");
    const shouldDisable = ref(false);
    const emailError = ref(null);
    const form = useForm(
      {
        email: "",
        message: ""
      }
    );
    const validateEmail = (email) => {
      var _a, _b, _c, _d, _e, _f;
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email)) {
        return ((_c = (_b = (_a = lang == null ? void 0 : lang.value) == null ? void 0 : _a.landing) == null ? void 0 : _b.contact) == null ? void 0 : _c.validationEmailInvalid) || "Please enter a valid email address.";
      }
      const parts = email.split("@");
      if (parts.length === 2) {
        const domain = parts[1];
        if (domain.length > 10) {
          return ((_f = (_e = (_d = lang == null ? void 0 : lang.value) == null ? void 0 : _d.landing) == null ? void 0 : _e.contact) == null ? void 0 : _f.validationDomainTooLong) || "Email domain is too long.";
        }
      }
      return null;
    };
    const isFormInvalid = computed(() => {
      if (shouldDisable.value) {
        return true;
      }
      if (!form.message) {
        return true;
      }
      if (!form.email) {
        emailError.value = null;
        return true;
      }
      const validationResult = validateEmail(form.email);
      emailError.value = validationResult;
      return validationResult !== null;
    });
    let enterTimeline;
    let exitTimeline;
    const enterAnimations = () => {
      if (enterTimeline)
        return enterTimeline;
      enterTimeline = gsap2.timeline({ defaults: { immediateRender: false, ease: "none" } });
      enterTimeline.set("#final", { opacity: 1, zIndex: 5 }, 0);
      enterTimeline.fromTo(
        ".contactus-box-animate",
        { x: "-30%" },
        { x: 0, duration: 1 },
        0
      );
      enterTimeline.fromTo(
        ".contactus-fields-wrapper-animate",
        { y: "20%" },
        { y: 0, duration: 1 },
        0.1
      );
      enterTimeline.fromTo(
        ".heart-left-hand-animate",
        { left: "-50vh" },
        {
          left: 0,
          display: "block",
          duration: 1
        },
        0.3
      );
      enterTimeline.fromTo(
        ".heart-right-hand-animate",
        { right: "-50vh" },
        {
          right: 0,
          display: "block",
          duration: 1
        },
        0.3
      );
      return enterTimeline;
    };
    const exitAnimations = () => {
      if (exitTimeline)
        return exitTimeline;
      exitTimeline = gsap2.timeline({ defaults: { immediateRender: false } });
      exitTimeline.to("#final", { opacity: 0, duration: 0.5 }, 0);
      exitTimeline.set("#final", { zIndex: 0 }, ">");
      return exitTimeline;
    };
    const screenHeight = computed(() => {
      return typeof window !== "undefined" ? window.screen.height : 1080;
    });
    __expose({ enterAnimations, exitAnimations, zIndex, element });
    return (_ctx, _push, _parent, _attrs) => {
      var _a, _b, _c, _d, _e, _f, _g, _h, _i, _j, _k, _l, _m, _n, _o, _p, _q, _r, _s, _t, _u, _v, _w, _x, _y, _z, _A;
      _push(`<!--[-->`);
      if (!unref(isMobile)) {
        _push(`<section style="${ssrRenderStyle({ "top": "0 !important", "left": "0 !important", "right": "0 !important", "bottom": "0 !important" })}" id="final" class="min-h-screen z-[5] top-0 left-0 right-0 bottom-0 fixed w-full bg-[#E1FFF5]" data-v-181ae701><div class="container mx-auto px-4 md:pt-20 pb-32" data-v-181ae701><div class="max-w-[1200px] mx-auto flex flex-col lg:flex-row h-full items-center justify-between gap-8 final-section-content-scale" data-v-181ae701><div class="lg:col-span-7 contactus-fields-wrapper-animate" data-v-181ae701><div class="lg:grid grid-cols-2 gap-8 bg-[#F4FFFC] backdrop-blur-md rounded-[48px] p-[clamp(12px,2vw,48px)] mb-[150px] relative fading-true-border" data-v-181ae701><div class="flex flex-col gap-4 contactus-address-fields-desktop" data-v-181ae701><div class="flex md:w-full items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]" data-v-181ae701><div class="w-6 h-6 text-[#22D15E] flex items-center justify-center pr-4 border-r-2 border-[#F2F3F3]" data-v-181ae701>`);
        _push(ssrRenderComponent(Icon, {
          name: "Call-3",
          size: "xl"
        }, null, _parent));
        _push(`</div><span class="text-[#1E1E1E] font-medium" data-v-181ae701>${ssrInterpolate(__props.settings.phone_number)}</span></div><div class="flex md:w-full items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]" data-v-181ae701><div class="w-6 h-6 text-[#22D15E] flex items-center justify-center pr-4 border-r-2 border-[#F2F3F3]" data-v-181ae701>`);
        _push(ssrRenderComponent(Icon, {
          name: "Message-3",
          size: "xl"
        }, null, _parent));
        _push(`</div><span class="text-[#1E1E1E] font-medium" data-v-181ae701>${ssrInterpolate(__props.settings.email)}</span></div><div class="flex items-center gap-3 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]" data-v-181ae701><div class="flex items-center justify-center border-r-2 border-[#F2F3F3]" data-v-181ae701><svg class="w-6 h-6 text-[#22D15E] mr-1" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-181ae701><path d="M11.9989 13.4295C13.722 13.4295 15.1189 12.0326 15.1189 10.3095C15.1189 8.58633 13.722 7.18945 11.9989 7.18945C10.2758 7.18945 8.87891 8.58633 8.87891 10.3095C8.87891 12.0326 10.2758 13.4295 11.9989 13.4295Z" stroke="currentColor" stroke-width="1.5" data-v-181ae701></path><path d="M3.62166 8.49C5.59166 -0.169998 18.4217 -0.159997 20.3817 8.5C21.5317 13.58 18.3717 17.88 15.6017 20.54C13.5917 22.48 10.4117 22.48 8.39166 20.54C5.63166 17.88 2.47166 13.57 3.62166 8.49Z" stroke="currentColor" stroke-width="1.5" data-v-181ae701></path></svg></div><span class="text-[#1E1E1E] font-medium leading-[1.15]" data-v-181ae701>${ssrInterpolate(__props.settings.address)}</span></div><div class="flex items-center gap-6 bg-[#FEFFFF] rounded-[10px] px-6 py-4 border border-[#D9E3E0]" data-v-181ae701><!--[-->`);
        ssrRenderList(__props.settings.socials, (social, index) => {
          _push(`<a${ssrRenderAttr("href", social.link)} class="w-6 h-6 flex justify-between text-[#22D15E] items-center hover:text-[#22D15E] transition-colors" data-v-181ae701><img${ssrRenderAttr("src", social.icon)} alt="Social Icon" loading="lazy" class="w-6 h-6" data-v-181ae701></a>`);
        });
        _push(`<!--]--></div></div><form class="space-y-4 flex-1" data-v-181ae701><input type="email"${ssrRenderAttr("value", unref(form).email)}${ssrRenderAttr("placeholder", (_c = (_b = (_a = unref(lang)) == null ? void 0 : _a.landing) == null ? void 0 : _b.contact) == null ? void 0 : _c.formEmailPlaceholder)} class="text-[14px] w-full bg-[#F3FFFC] rounded-2xl px-6 py-4 text-[#949494] placeholder-[#949494] border-2 border-[#D9E3E0] focus:outline-none focus:ring-0 focus:border focus:border-white/20" data-v-181ae701>`);
        if (emailError.value) {
          _push(`<p class="text-red-500 text-sm mt-1 -mb-2 px-6" data-v-181ae701>${ssrInterpolate(emailError.value)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<textarea${ssrRenderAttr("placeholder", (_f = (_e = (_d = unref(lang)) == null ? void 0 : _d.landing) == null ? void 0 : _e.contact) == null ? void 0 : _f.formMessagePlaceholder)}${ssrRenderAttr("rows", screenHeight.value <= 768 ? 2 : 4)} class="text-[14px] w-full bg-[#F3FFFC] rounded-2xl px-6 py-4 text-[#949494] placeholder-[#949494] resize-none border-2 border-[#D9E3E0]" data-v-181ae701>${ssrInterpolate(unref(form).message)}</textarea><button${ssrIncludeBooleanAttr(isFormInvalid.value) ? " disabled" : ""} type="submit" class="w-full bg-[#22D15E] text-white rounded-2xl py-4 font-semibold hover:bg-[#1bb850] transition-colors" data-v-181ae701>${ssrInterpolate(sendButtonText.value)}</button></form></div></div><div class="lg:col-span-5 mt-8 h-full md:mt-0 contactus-box-animate self-start" data-v-181ae701><div class="lg:w-[440px] relative overflow-hidden bg-gradient-to-b from-[#96FFE1]/95 via-white/20 via-60% to-white/20 shadow-sm backdrop-blur-md rounded-t-full xl:min-h-[calc(100vh-8rem)] flex flex-col items-center justify-start pt-12 text-center" data-v-181ae701><h2 class="text-[clamp(36px,3.7vw,48px)] font-bold text-[#1E1E1E] mb-4 w-[80%] leading-[56px]" data-v-181ae701>${ssrInterpolate(__props.settings.title[unref(currentLang)] ?? "")}</h2><p class="text-[#1E1E1E]/70 max-w-[77%] mb-8 text-justify" data-v-181ae701>${ssrInterpolate(__props.settings.description[unref(currentLang)] ?? "")}</p><div class="relative w-full overflow-hidden h-[400px] md:h-[370px] desktop-hands" data-v-181ae701><img src="/images/landing/hands-showing-heart-sign-left.webp" alt="Contact" loading="lazy" class="heart-left-hand-animate absolute hidden bottom-0 w-[230px]" data-v-181ae701><img src="/images/landing/hands-showing-heart-sign-right.webp" alt="Contact" loading="lazy" class="heart-right-hand-animate absolute hidden bottom-0 w-[220px]" data-v-181ae701><div class="w-full h-full bottom-0 opacity-30 absolute bg-[#51FFE2]/30" data-v-181ae701></div></div></div></div></div></div><footer class="absolute bottom-0 left-0 right-0 backdrop-blur-xl pb-2.5 z-10" data-v-181ae701><div class="container mx-auto px-4" data-v-181ae701><div class="mx-auto flex flex-col md:flex-row items-center justify-center gap-8 md:gap-0" data-v-181ae701><div class="flex items-center gap-4 border-b md:border-b-0 md:border-r border-[#1E1E1E]/10 pb-4 md:pb-0 md:pr-8" data-v-181ae701><img src="/images/logo.svg" alt="SafePocket" loading="lazy" class="h-12" data-v-181ae701><div data-v-181ae701><div class="text-[#1E1E1E] font-bold text-xl" data-v-181ae701>${ssrInterpolate((_i = (_h = (_g = unref(lang)) == null ? void 0 : _g.landing) == null ? void 0 : _h.footer) == null ? void 0 : _i.safe)}<span class="text-[#22D15E]" data-v-181ae701>${ssrInterpolate((_l = (_k = (_j = unref(lang)) == null ? void 0 : _j.landing) == null ? void 0 : _k.footer) == null ? void 0 : _l.pocket)}</span></div><div class="text-[#1E1E1E]/60 text-sm" data-v-181ae701>${ssrInterpolate((_o = (_n = (_m = unref(lang)) == null ? void 0 : _m.landing) == null ? void 0 : _n.footer) == null ? void 0 : _o.tagline)}</div></div></div><div class="flex items-center gap-6 px-8 flex-wrap" data-v-181ae701><!--[-->`);
        ssrRenderList(__props.footerPages, (page) => {
          _push(`<a${ssrRenderAttr("href", _ctx.route("page", { slug: page.slug }))} class="text-[#1E1E1E]/60 hover:text-[#1E1E1E] transition-colors text-sm font-medium" data-v-181ae701>${ssrInterpolate(page.label[unref(currentLang)] ?? "")}</a>`);
        });
        _push(`<!--]--></div></div><div class="h-[1px] mt-6 bg-[#1E1E1E]/10 w-full" data-v-181ae701></div><div class="flex items-center justify-center my-2.5 gap-4 pb-4 md:pb-0 md:px-8" data-v-181ae701><!--[-->`);
        ssrRenderList(props.footerSettings.payments, (paymentLogo, index) => {
          _push(`<img${ssrRenderAttr("src", paymentLogo.image)} alt="SafePocket" loading="lazy" class="h-9" data-v-181ae701>`);
        });
        _push(`<!--]--></div><div class="text-center text-[#1E1E1E]/60 text-sm" data-v-181ae701>${ssrInterpolate((_r = (_q = (_p = unref(lang)) == null ? void 0 : _p.landing) == null ? void 0 : _q.footer) == null ? void 0 : _r.poweredBy)}</div></div></footer></section>`);
      } else {
        _push(`<!---->`);
      }
      if (unref(isMobile)) {
        _push(`<section id="final" data-v-181ae701><div class="bg-gradient-to-b pt-[51px] border border-solid border-[#00FFB73D] from-[#96FFE1]/95 via-white/20 via-60% to-white/20 rounded-tl-full rounded-tr-full rounded-bl-[500px] rounded-br-[500px] relative flex flex-col items-center text-center" data-v-181ae701><h2 class="text-[26px] font-bold text-[#0C2828]" data-v-181ae701>${ssrInterpolate(__props.settings.title[unref(currentLang)] ?? "")}</h2><span class="font-medium text-[15px] w-[65%] px-4 lg:w-full lg:px-[30px] text-[#0C2828]" data-v-181ae701>${ssrInterpolate(__props.settings.description[unref(currentLang)] ?? "")}</span><div class="relative w-full md:w-[86%] lg:w-[94%] overflow-hidden h-[400px]" data-v-181ae701><img src="/images/landing/hands-showing-heart-sign-left.webp" alt="Contact" loading="lazy" class="absolute left-0 bottom-0 w-[51%]" data-v-181ae701><img src="/images/landing/hands-showing-heart-sign-right.webp" alt="Contact" loading="lazy" class="absolute right-0 bottom-0 w-[49.5%]" data-v-181ae701></div></div><div class="bg-white/90 border w-full border-solid border-[#00FFB73D] rounded-[57px] px-5 py-[51px] backdrop-blur-[34px] flex flex-col gap-10" data-v-181ae701><div class="flex flex-col w-full gap-5" data-v-181ae701><span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]" data-v-181ae701><span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]" data-v-181ae701><svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-181ae701><mask id="mask0_2037_67288" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29" data-v-181ae701><path fill-rule="evenodd" clip-rule="evenodd" d="M13.3352 14.8038C17.9891 19.4564 19.0449 14.0738 22.0081 17.0349C24.8648 19.8909 25.2028 21.4793 22.8873 24.0815C22.4339 24.4459 19.5534 28.8293 9.43019 18.7089C-0.694234 8.58733 3.68667 5.70385 4.05112 5.25061C7.11598 2.95988 8.44373 3.88499 11.0984 6.12955C14.0616 9.09191 8.68126 10.1511 13.3352 14.8038Z" stroke="#717375" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" data-v-181ae701></path></mask><g mask="url(#mask0_2037_67288)" data-v-181ae701><rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020" data-v-181ae701></rect></g></svg></span><span class="grow text-[14px] font-medium text-[#121212]" data-v-181ae701>${ssrInterpolate(__props.settings.phone_number)}</span></span><span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]" data-v-181ae701><span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]" data-v-181ae701><svg width="28" height="29" viewBox="0 0 28 29" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-181ae701><mask id="mask0_2037_67292" style="${ssrRenderStyle({ "mask-type": "alpha" })}" maskUnits="userSpaceOnUse" x="0" y="0" width="28" height="29" data-v-181ae701><path fill-rule="evenodd" clip-rule="evenodd" d="M5.89761 6.62262C4.43213 8.0254 3.737 10.367 3.737 14.3003C3.737 18.233 4.43212 20.5747 5.89763 21.9776C7.37445 23.3914 9.84845 24.0616 13.9731 24.0616C18.0978 24.0616 20.5718 23.3914 22.0486 21.9776C23.5141 20.5747 24.2092 18.233 24.2092 14.3003C24.2092 10.367 23.5141 8.0254 22.0486 6.62262C20.5718 5.209 18.0978 4.53906 13.9731 4.53906C9.84837 4.53906 7.3744 5.209 5.89761 6.62262ZM4.6875 5.35843C6.68293 3.44837 9.76452 2.78906 13.9731 2.78906C18.1817 2.78906 21.2633 3.44837 23.2587 5.35843C25.2655 7.27934 25.9592 10.2558 25.9592 14.3003C25.9592 18.3443 25.2655 21.3207 23.2587 23.2417C21.2633 25.152 18.1818 25.8116 13.9731 25.8116C9.76444 25.8116 6.68288 25.152 4.68748 23.2417C2.68077 21.3207 1.987 18.3443 1.987 14.3003C1.987 10.2558 2.68075 7.27934 4.6875 5.35843ZM19.7982 10.2986C20.1076 9.92752 20.6592 9.87739 21.0304 10.1867C21.4017 10.496 21.4519 11.0478 21.1425 11.419L20.4703 10.8589C21.1425 11.419 21.1427 11.4189 21.1425 11.419L21.1382 11.4242L21.1285 11.4358L21.0931 11.4774C21.0627 11.5131 21.0185 11.5644 20.962 11.6289C20.8489 11.7579 20.6856 11.9404 20.4816 12.1587C20.0745 12.5942 19.4998 13.1775 18.833 13.7635C18.1693 14.3468 17.3953 14.9496 16.5895 15.4108C15.7976 15.864 14.8924 16.2287 13.9861 16.2287C13.0806 16.2287 12.1733 15.8643 11.3785 15.4117C10.5693 14.951 9.79054 14.3488 9.1218 13.7659C8.44994 13.1802 7.87018 12.5972 7.45922 12.1619C7.25322 11.9437 7.08835 11.7612 6.97413 11.6323C6.91699 11.5679 6.87244 11.5167 6.84168 11.481L6.80599 11.4394L6.79615 11.4279L6.79237 11.4234C6.79224 11.4232 6.7918 11.4227 7.46095 10.8589L6.79237 11.4234C6.48099 11.0538 6.52759 10.5012 6.89715 10.1898C7.26664 9.87844 7.81853 9.92554 8.12994 10.2949C8.12992 10.2949 8.12996 10.295 8.12994 10.2949L8.13125 10.2965L8.1378 10.3042L8.16662 10.3378C8.19266 10.3679 8.23216 10.4133 8.28392 10.4718C8.3875 10.5887 8.53989 10.7574 8.73172 10.9605C9.11641 11.368 9.65456 11.9087 10.2717 12.4467C10.892 12.9874 11.5734 13.5089 12.2444 13.891C12.9297 14.2812 13.5226 14.4787 13.9861 14.4787C14.4494 14.4787 15.0395 14.2815 15.7202 13.8919C16.3869 13.5104 17.0629 12.9894 17.6778 12.449C18.2896 11.9114 18.8224 11.371 19.2031 10.9637C19.393 10.7606 19.5437 10.592 19.6461 10.4752C19.6973 10.4168 19.7363 10.3715 19.762 10.3413L19.7905 10.3078L19.7969 10.3002L19.7982 10.2986Z" fill="#717375" data-v-181ae701></path></mask><g mask="url(#mask0_2037_67292)" data-v-181ae701><rect width="28" height="28" transform="translate(0 0.336914)" fill="#202020" data-v-181ae701></rect></g></svg></span><span class="grow text-[14px] font-medium text-[#121212]" data-v-181ae701>${ssrInterpolate(__props.settings.email)}</span></span><span class="w-full flex rounded-[10px] items-center py-5 px-[30px] border border-solid border-[#E6E7EA]" data-v-181ae701><span class="flex items-center justify-center pr-[15px] w-[40px] border-r border-solid border-[#121212] mr-[11px]" data-v-181ae701><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" data-v-181ae701><path d="M11.9989 13.4295C13.722 13.4295 15.1189 12.0326 15.1189 10.3095C15.1189 8.58633 13.722 7.18945 11.9989 7.18945C10.2758 7.18945 8.87891 8.58633 8.87891 10.3095C8.87891 12.0326 10.2758 13.4295 11.9989 13.4295Z" stroke="#000000" stroke-width="1.5" data-v-181ae701></path><path d="M3.62166 8.49C5.59166 -0.169998 18.4217 -0.159997 20.3817 8.5C21.5317 13.58 18.3717 17.88 15.6017 20.54C13.5917 22.48 10.4117 22.48 8.39166 20.54C5.63166 17.88 2.47166 13.57 3.62166 8.49Z" stroke="#000000" stroke-width="1.5" data-v-181ae701></path></svg></span><span class="grow text-[14px] font-medium text-[#121212]" data-v-181ae701>${ssrInterpolate(__props.settings.address)}</span></span><span class="w-full flex rounded-[10px] items-center justify-center gap-[50px] py-5 px-[30px] border border-solid border-[#E6E7EA]" data-v-181ae701><!--[-->`);
        ssrRenderList(__props.settings.socials, (social, index) => {
          _push(`<a${ssrRenderAttr("href", social.link)} class="flex items-center justify-center" data-v-181ae701><img${ssrRenderAttr("src", social.icon)} alt="Social Icon" loading="lazy" class="w-6 h-6" data-v-181ae701></a>`);
        });
        _push(`<!--]--></span></div><form class="flex w-full flex-col gap-[25px]" data-v-181ae701><span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4" data-v-181ae701><input${ssrRenderAttr("placeholder", (_u = (_t = (_s = unref(lang)) == null ? void 0 : _s.landing) == null ? void 0 : _t.contact) == null ? void 0 : _u.formEmailPlaceholder)}${ssrRenderAttr("value", unref(form).email)} class="w-full focus-visible:border-none focus:border-none text-[#949494] border-none grow font-medium text-[14px]" data-v-181ae701></span>`);
        if (emailError.value) {
          _push(`<p class="text-red-500 text-sm mt-1 -mb-2 px-6" data-v-181ae701>${ssrInterpolate(emailError.value)}</p>`);
        } else {
          _push(`<!---->`);
        }
        _push(`<span class="w-full border border-solid border-[#E6E7EA] rounded-3xl px-6 py-4" data-v-181ae701><textarea${ssrRenderAttr("placeholder", (_x = (_w = (_v = unref(lang)) == null ? void 0 : _v.landing) == null ? void 0 : _w.contact) == null ? void 0 : _x.formMessagePlaceholder)} rows="6" class="w-full border-none rounded-3xl text-[#949494] grow font-medium text-[14px] placeholder-[#1E1E1E]/60 resize-none" data-v-181ae701>${ssrInterpolate(unref(form).message)}</textarea></span><button${ssrIncludeBooleanAttr(isFormInvalid.value) ? " disabled" : ""} class="w-full text-center h-[55px] flex justify-center items-center rounded-[10px] bg-[#22D15E] text-white text-[14px] font-bold" type="submit" data-v-181ae701>${ssrInterpolate(sendButtonText.value)}</button></form></div><div class="py-[30px] px-5 flex flex-col gap-[30px] w-full" data-v-181ae701><div class="flex flex-col gap-5 w-full" data-v-181ae701><div class="flex flex-col gap-2.5 w-full items-start" data-v-181ae701><span class="flex items-center justify-center" data-v-181ae701><img src="/images/logo.svg" alt="SafePocket" loading="lazy" class="h-12" data-v-181ae701></span><span class="text-[17px] font-bold text-black" data-v-181ae701><span class="text-ex-success" data-v-181ae701>SAFE</span>POCKET </span><span class="text-[12px] font-medium text-black" data-v-181ae701> Have a Safe Transaction </span></div><div class="flex items-center justify-start gap-5 flex-wrap" data-v-181ae701><!--[-->`);
        ssrRenderList(__props.footerPages, (page) => {
          _push(`<a${ssrRenderAttr("href", _ctx.route("page", { slug: page.slug }))} class="text-[12px] font-normal text-black" data-v-181ae701>${ssrInterpolate(page.label[unref(currentLang)] ?? "")}</a>`);
        });
        _push(`<!--]--></div></div><div class="flex gap-2.5 w-full items-start flex-wrap" data-v-181ae701><!--[-->`);
        ssrRenderList(props.footerSettings.payments, (paymentLogo, index) => {
          _push(`<span class="flex items-center justify-center" data-v-181ae701><img${ssrRenderAttr("src", paymentLogo.image)} alt="SafePocket" loading="lazy" class="h-9" data-v-181ae701></span>`);
        });
        _push(`<!--]--></div><div class="flex items-end justify-center w-full font-medium text-[12px] text-black" data-v-181ae701>${ssrInterpolate((_A = (_z = (_y = unref(lang)) == null ? void 0 : _y.landing) == null ? void 0 : _z.footer) == null ? void 0 : _A.poweredBy)}</div></div></section>`);
      } else {
        _push(`<!---->`);
      }
      _push(`<!--]-->`);
    };
  }
};
const _sfc_setup$2 = _sfc_main$2.setup;
_sfc_main$2.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Landing/Final.vue");
  return _sfc_setup$2 ? _sfc_setup$2(props, ctx) : void 0;
};
const Final = /* @__PURE__ */ _export_sfc(_sfc_main$2, [["__scopeId", "data-v-181ae701"]]);
const __variableDynamicImportRuntimeHelper = (glob, path, segs) => {
  const v2 = glob[path];
  if (v2) {
    return typeof v2 === "function" ? v2() : Promise.resolve(v2);
  }
  return new Promise((_2, reject) => {
    (typeof queueMicrotask === "function" ? queueMicrotask : setTimeout)(
      reject.bind(
        null,
        new Error(
          "Unknown variable dynamic import: " + path + (path.split("/").length !== segs ? ". Note that variables only represent file names one level deep." : "")
        )
      )
    );
  });
};
async function useLanguageLoader(languages) {
  const modules = {};
  const langCodes = Object.keys(languages);
  const importPromises = langCodes.map((langCode) => {
    return __variableDynamicImportRuntimeHelper(/* @__PURE__ */ Object.assign({ "../lang/en.js": () => import("./assets/en-ChV4WNKO.js"), "../lang/et.js": () => import("./assets/et-D46zYVMs.js"), "../lang/lt.js": () => import("./assets/lt-l9PAtZAW.js"), "../lang/lv.js": () => import("./assets/lv-C2vYe406.js"), "../lang/ru.js": () => import("./assets/ru-DQjAes4E.js") }), `../lang/${langCode}.js`, 3);
  });
  const resolvedModules = await Promise.all(importPromises);
  langCodes.forEach((langCode, index) => {
    modules[langCode] = resolvedModules[index].default;
  });
  return modules;
}
const _sfc_main$1 = {
  __name: "Chatwoot",
  __ssrInlineRender: true,
  setup(__props) {
    const loadChatwoot = () => {
      (function(d2, t3) {
        const BASE_URL = "https://chat.safepocket.eu";
        const g2 = d2.createElement(t3), s2 = d2.getElementsByTagName(t3)[0];
        g2.src = BASE_URL + "/packs/js/sdk.js";
        g2.async = true;
        s2.parentNode.insertBefore(g2, s2);
        g2.onload = function() {
          window.chatwootSDK.run({
            websiteToken: "kKe3yREiXDrxRFpbdZYnJueS",
            baseUrl: BASE_URL
          });
        };
      })(document, "script");
    };
    const unloadChatwoot = () => {
      if (window.$chatwoot) {
        window.$chatwoot.toggleBubbleVisibility("hide");
      }
    };
    onMounted(() => {
      loadChatwoot();
    });
    onUnmounted(() => {
      unloadChatwoot();
    });
    return (_ctx, _push, _parent, _attrs) => {
    };
  }
};
const _sfc_setup$1 = _sfc_main$1.setup;
_sfc_main$1.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Components/Chatwoot.vue");
  return _sfc_setup$1 ? _sfc_setup$1(props, ctx) : void 0;
};
const heroToTransactionUnits = 1.1;
const _sfc_main = {
  __name: "Landing2",
  __ssrInlineRender: true,
  props: {
    settings: { type: Object, required: true },
    footerPages: { type: Object, required: true },
    languages: { type: Object, required: true },
    user: { type: Object, default: null }
  },
  setup(__props) {
    if (typeof window !== "undefined") {
      gsap.registerPlugin(ScrollTrigger, ScrollToPlugin);
      provide("gsap", gsap);
    } else {
      provide("gsap", {});
    }
    const props = __props;
    const componentMap = { Hero, TransactionPath, PaymentMethods: _sfc_main$5, Features, Faq, Final };
    let languages = {};
    props.languages.forEach((language) => {
      languages[language.key] = {
        name: language.name,
        active: language.active
      };
    });
    const langFiles = ref(null);
    const currentLanguage = ref("en");
    provide("currentLanguage", currentLanguage);
    const getLang = () => {
      var _a;
      if (!langFiles.value || !langFiles.value[currentLanguage.value]) {
        return ((_a = langFiles.value) == null ? void 0 : _a["en"]) || {};
      }
      return langFiles.value[currentLanguage.value];
    };
    const lang = ref(getLang());
    provide("lang", lang);
    watch(currentLanguage, (newLang) => {
      if (typeof window !== "undefined") {
        localStorage.setItem("language", newLang);
      }
      lang.value = getLang();
    });
    const selectLanguage = (langCode) => {
      currentLanguage.value = langCode;
    };
    const toggleFaq = (faqItem) => {
      faqItem.isOpen = !faqItem.isOpen;
    };
    const sections = ref([
      { component: "Hero", props: { settings: props.settings.hero_section }, events: {}, object: null, zIndex: 10 },
      { component: "TransactionPath", props: { settings: props.settings.transaction_section }, events: {}, object: null, zIndex: 9 },
      { component: "PaymentMethods", props: { settings: props.settings.payment_section }, events: {}, object: null, zIndex: 8 },
      { component: "Features", props: { settings: props.settings.features_section }, events: {}, object: null, zIndex: 7 },
      { component: "Faq", props: { settings: props.settings.faq_section }, events: { toggleFaq }, object: null, zIndex: 6 },
      { component: "Final", props: { settings: props.settings.contact_section, footerPages: props.footerPages, footerSettings: props.settings.footer_section }, events: {}, object: null, zIndex: 5 }
    ]);
    const currentIndex = ref(0);
    const screenWidth = ref(1920);
    const isMobile = ref(false);
    provide("isMobile", isMobile);
    let masterTimeline;
    let shakeTimeline;
    let masterScrollTrigger = null;
    const setComponentsRef = (el, index) => {
      if (el) sections.value[index].object = el;
    };
    const scrollPerUnit = (typeof window !== "undefined" ? window.innerHeight : 1080) * 1.5;
    const getScrollPositionForSection = (index) => {
      if (index === 0) return 0;
      if (index === 1) return scrollPerUnit;
      if (index === 2) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit * 0.8;
      if (index === 3) return (heroToTransactionUnits + (index - 1)) * scrollPerUnit;
      return (heroToTransactionUnits + (index - 1)) * scrollPerUnit;
    };
    const mobileMenuItemsClick = (section) => {
      const index = sections.value.findIndex((s2) => s2.component.toLowerCase() === section);
      if (index !== -1 && typeof window !== "undefined") {
        window.scrollTo({ top: getScrollPositionForSection(index), behavior: "smooth" });
      }
    };
    const scrollToSection = (index) => {
      if (!masterScrollTrigger || typeof window === "undefined") return;
      const sectionCount = sections.value.length - 1;
      const targetProgress = index / sectionCount;
      let scrollOffset = 1;
      if (index === 1) {
        scrollOffset = 1.2;
      } else if (index === 3) {
        scrollOffset = 0.75;
      }
      const targetScroll = masterScrollTrigger.start + targetProgress * scrollOffset * (masterScrollTrigger.end - masterScrollTrigger.start);
      const distance = Math.abs(window.scrollY - targetScroll);
      const duration = gsap.utils.clamp(
        0.6,
        3,
        distance / 1200
      );
      gsap.to(window, {
        scrollTo: targetScroll,
        duration,
        ease: "power3.out",
        overwrite: "auto"
      });
    };
    const jumpToSection = (index) => {
      scrollToSection(index);
    };
    onMounted(async () => {
      if (typeof window !== "undefined") {
        currentLanguage.value = localStorage.getItem("language") || "en";
        screenWidth.value = window.innerWidth;
        isMobile.value = screenWidth.value < 1024;
      }
      const data = await useLanguageLoader(languages);
      langFiles.value = data;
      lang.value = getLang();
      await nextTick();
      if (isMobile.value) {
        const heroSection = sections.value[0];
        if (heroSection == null ? void 0 : heroSection.object) {
          const heroExitAnim = heroSection.object.exitAnimations();
          gsap.timeline({
            scrollTrigger: {
              trigger: "#hero",
              start: "top top",
              end: "+=100%",
              scrub: 1,
              pin: true,
              anticipatePin: 1,
              onLeave: () => {
                gsap.to(".left-hand", { autoAlpha: 0, x: "-100%", duration: 0.5 });
                gsap.to(".right-hand", { autoAlpha: 0, x: "100%", duration: 0.5 });
              },
              onEnterBack: () => {
                gsap.to(".left-hand", { autoAlpha: 1, x: 0, duration: 0.5 });
                gsap.to(".right-hand", { autoAlpha: 1, x: 0, duration: 0.5 });
              }
            }
          }).add(heroExitAnim.timeScale(2), 0);
        }
        return;
      }
      shakeTimeline = gsap.timeline({ paused: true, repeat: -1, yoyo: true });
      shakeTimeline.to(".left-hand", {
        x: "-=3",
        y: "+=3",
        rotate: -14,
        ease: "sine.inOut",
        duration: 2
      }, 0).to(".right-hand", {
        x: "-=8",
        y: "-=5",
        rotate: 5,
        ease: "sine.inOut",
        duration: 2
      }, 0);
      const otherTransitionsUnits = sections.value.length - 2;
      const totalScrollDistance = (heroToTransactionUnits + otherTransitionsUnits) * scrollPerUnit;
      masterTimeline = gsap.timeline({
        scrollTrigger: {
          trigger: ".section-container",
          start: "top top",
          end: "+=" + totalScrollDistance,
          scrub: 1,
          pin: true,
          onUpdate: (self) => {
            currentIndex.value = Math.round(self.progress * (sections.value.length - 1));
          },
          onRefresh(self) {
            masterScrollTrigger = self;
          }
        }
      });
      const transitionDuration = 1.5;
      sections.value.forEach((section, i2) => {
        if (i2 === 0) return;
        const prevSection = sections.value[i2 - 1];
        const currentSection = sections.value[i2];
        const targetElement = currentSection.object.element;
        gsap.set(targetElement, { zIndex: section.zIndex });
        const enterAnim = currentSection.object.enterAnimations();
        const exitAnim = prevSection.object.exitAnimations();
        const isHeroToTransaction = i2 === 1;
        const thisDuration = isHeroToTransaction ? 1.5 : transitionDuration * 1.2;
        const enterDuration = enterAnim.duration() || 1;
        const exitDuration = exitAnim.duration() || 1;
        if (isHeroToTransaction) {
          exitAnim.timeScale(exitDuration / thisDuration * 1.6);
          enterAnim.timeScale(enterDuration / transitionDuration * 0.6);
        } else {
          enterAnim.timeScale(enterDuration / transitionDuration);
          exitAnim.timeScale(exitDuration / transitionDuration);
        }
        let position = i2 === 1 ? 0 : 2 + (i2 - 2) * transitionDuration;
        masterTimeline.add(exitAnim, position);
        masterTimeline.add(enterAnim, position);
        if (i2 === 2 && typeof window !== "undefined" && window.innerWidth >= 1024) {
          masterTimeline.to(".left-hand", { x: "-200%", autoAlpha: 0, duration: transitionDuration }, position + 1.5);
          masterTimeline.to(".right-hand", { x: "200%", autoAlpha: 0, duration: transitionDuration }, position + 1.5);
        }
      });
      let shakeIdleTimer = null;
      let isInTransactionSection = false;
      const transactionVisibleStart = scrollPerUnit * 2;
      const transactionVisibleEnd = scrollPerUnit * 2.5;
      const checkAndStartShake = () => {
        if (isInTransactionSection && shakeTimeline.paused()) {
          shakeTimeline.play();
        }
      };
      const resetShakeTimer = () => {
        if (!shakeTimeline.paused()) shakeTimeline.pause();
        if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        if (isInTransactionSection) {
          shakeIdleTimer = setTimeout(checkAndStartShake, 1500);
        }
      };
      ScrollTrigger.create({
        trigger: "body",
        start: () => transactionVisibleStart + "px top",
        end: () => transactionVisibleEnd + "px top",
        onEnter: () => {
          isInTransactionSection = true;
          gsap.to(".left-hand", { y: "+=50", duration: 0.5, ease: "power2.out" });
          gsap.to(".right-hand", { zIndex: 8, duration: 0.5 });
          resetShakeTimer();
        },
        onLeave: () => {
          isInTransactionSection = false;
          shakeTimeline.pause();
          gsap.to(".left-hand", { y: "-=50", duration: 0.3, ease: "power2.in" });
          gsap.to(".right-hand", { zIndex: 999999, duration: 0 });
          if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        },
        onEnterBack: () => {
          isInTransactionSection = true;
          gsap.to(".left-hand", { y: "+=50", duration: 0.5, ease: "power2.out" });
          resetShakeTimer();
        },
        onLeaveBack: () => {
          isInTransactionSection = false;
          shakeTimeline.pause();
          gsap.to(".left-hand", { y: "-=50", duration: 0.3, ease: "power2.in" });
          if (shakeIdleTimer) clearTimeout(shakeIdleTimer);
        },
        onUpdate: () => {
          if (isInTransactionSection) resetShakeTimer();
        }
      });
    });
    onUnmounted(() => {
      ScrollTrigger.getAll().forEach((t3) => t3.kill());
      if (shakeTimeline) shakeTimeline.kill();
      if (masterTimeline) masterTimeline.kill();
    });
    return (_ctx, _push, _parent, _attrs) => {
      _push(`<!--[-->`);
      _push(ssrRenderComponent(unref(Head), { title: "SafePocket - Escrow Transactions & FAQ" }, null, _parent));
      _push(`<div class="main-wrapper bg-[#D0FFF3]" data-v-2410ad20>`);
      _push(ssrRenderComponent(Navigation, {
        onChangeLang: selectLanguage,
        onJumpToSection: jumpToSection,
        onMobileMenuClick: mobileMenuItemsClick,
        languages: unref(languages),
        user: __props.user,
        class: "fixed top-0 left-0 w-full z-[100]"
      }, null, _parent));
      _push(`<img src="/images/landing/left-hand.webp" alt="Left Hand" loading="eager" class="left-hand z-[99999999] fixed min-w-[175px] w-[31%] left-[20px] bottom-[20px] hidden lg:block" data-v-2410ad20><img src="/images/landing/right-hand.webp" alt="Right Hand" loading="eager" class="right-hand z-[999999] fixed min-w-[175px] w-[31%] right-[0px] bottom-[10px] hidden lg:block" data-v-2410ad20><img src="/images/landing/left-hand.webp" alt="Left Hand" loading="eager" class="left-hand z-[99999999] fixed w-[140px] left-[-20px] bottom-[20px] lg:hidden" data-v-2410ad20><img src="/images/landing/right-hand.webp" alt="Right Hand" loading="eager" class="right-hand z-[999999] fixed w-[140px] right-[-20px] bottom-[20px] lg:hidden" data-v-2410ad20><div class="${ssrRenderClass(isMobile.value.value ? "mobile-sections" : "section-container relative w-full h-screen overflow-hidden")}" data-v-2410ad20><!--[-->`);
      ssrRenderList(sections.value, (section, index) => {
        ssrRenderVNode(_push, createVNode(resolveDynamicComponent(componentMap[section.component]), mergeProps({ key: index }, { ref_for: true }, section.props || {}, toHandlers(section.events || {}), {
          ref_for: true,
          ref: (el) => setComponentsRef(el, index),
          class: isMobile.value.value ? "" : "absolute top-0 left-0 w-full h-full"
        }), null), _parent);
      });
      _push(`<!--]--></div></div>`);
      _push(ssrRenderComponent(_sfc_main$1, null, null, _parent));
      _push(`<!--]-->`);
    };
  }
};
const _sfc_setup = _sfc_main.setup;
_sfc_main.setup = (props, ctx) => {
  const ssrContext = useSSRContext();
  (ssrContext.modules || (ssrContext.modules = /* @__PURE__ */ new Set())).add("resources/js/Pages/Landing2.vue");
  return _sfc_setup ? _sfc_setup(props, ctx) : void 0;
};
const LandingPage = /* @__PURE__ */ _export_sfc(_sfc_main, [["__scopeId", "data-v-2410ad20"]]);
createServer(
  (page) => createInertiaApp({
    page,
    render: (app) => {
      if (page.component.toLowerCase() === "landing2") {
        return renderToString(app);
      }
      return null;
    },
    resolve: (name) => {
      const pages = {
        "landing2": LandingPage,
        "Landing2": LandingPage
      };
      return pages[name] || { render: () => h$1("div") };
    },
    setup({ App, props, plugin }) {
      const serverZiggy = page.props.ziggy || {};
      const ziggyConfig = {
        ...Ziggy$1,
        ...serverZiggy,
        routes: {
          ...Ziggy$1.routes,
          ...serverZiggy.routes || {}
        }
      };
      return createSSRApp({
        render: () => h$1(App, props)
      }).use(plugin).use(_, ziggyConfig);
    }
  })
);
