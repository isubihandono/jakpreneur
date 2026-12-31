module.exports = {
  root: true,
  env: {
    browser: true,
    jquery: true
  },
  parserOptions: {
    parser: 'babel-eslint',
    ecmaVersion: 11,
  },
  extends: [
    'plugin:vue/recommended',
    // '@vue/prettier',
    // 'plugin:prettier/recommended'
  ],
  plugins: [
    'vue',
    // 'syntax-dynamic-import',
    // 'prettier'
  ],
  rules: {
    'no-console': process.env.NODE_ENV === 'production' ? 'error' : 'off',
    'no-debugger': process.env.NODE_ENV === 'production' ? 'error' : 'off',
    'vue/attributes-order': 'off',
    'vue/html-self-closing': ['error', {
      html: {
        void: 'any',
        normal: 'any',
        component: 'never'
      },
      svg: 'never',
      math: 'never'
    }],
    'vue/no-use-v-if-with-v-for': 'off',
    'vue/html-closing-bracket-newline': 'off',
    'vue/multiline-html-element-content-newline': 'off',
    'vue/singleline-html-element-content-newline': 'off',
    'vue/max-attributes-per-line': 'off',
    'vue/no-unused-vars': 'off',
    'vue/no-v-html': 'off',
    'vue/require-default-prop':'off',
    'vue/no-unused-components':'off',
    'vue/require-prop-types':'off',
    'vue/v-bind-style': 'off'
  }
}
