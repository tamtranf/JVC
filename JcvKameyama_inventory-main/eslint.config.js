import eslint from '@eslint/js'
import eslintPluginVue from 'eslint-plugin-vue'
import prettier from 'eslint-config-prettier'
import vueParser from 'vue-eslint-parser'

const isDevelopment = process.env.NODE_ENV !== 'production'

export default [
  eslint.configs.recommended,
  {
    files: ['resources/js/**/*.{js,jsx,vue}', 'resources/js/**/*.{cjs,mjs}', '*.{js,cjs,mjs}'],
    ignores: ['node_modules/**', 'public/**', 'vendor/**', 'dist/**', '*.d.ts'],
    languageOptions: {
      parser: vueParser,
      parserOptions: {
        ecmaVersion: 'latest',
        sourceType: 'module',
        ecmaFeatures: {
          jsx: true
        }
      },
      globals: {
        process: 'readonly',
        require: 'readonly',
        module: 'readonly',
        window: 'readonly',
        navigator: 'readonly',
        performance: 'readonly',
        console: 'readonly',
        alert: 'readonly',
        localStorage: 'readonly',
        sessionStorage: 'readonly',
        setTimeout: 'readonly',
        clearTimeout: 'readonly',
        URLSearchParams: 'readonly',
        document: 'readonly'
      }
    },
    plugins: {
      vue: eslintPluginVue
    },
    rules: {
      // Vue specific rules
      'vue/script-setup-uses-vars': 'error',
      'vue/multi-word-component-names': 'off',
      'vue/require-default-prop': 'off',
      'vue/no-unused-vars': 'error',

      // General rules
      'no-console': isDevelopment ? 'off' : 'warn',
      'no-debugger': isDevelopment ? 'off' : 'warn',

      // Coding style
      semi: ['error', 'never'],
      quotes: ['error', 'single'],
      indent: ['error', 2],
      'comma-dangle': ['error', 'never'],

      // Vue template rules
      'vue/html-indent': ['error', 2],
      'vue/html-closing-bracket-newline': [
        'error',
        {
          singleline: 'never',
          multiline: 'always'
        }
      ],
      'vue/max-attributes-per-line': [
        'error',
        {
          singleline: 3,
          multiline: 1
        }
      ]
    }
  },
  prettier
]
