require('dotenv').config()
const path = require('path')
const webpack = require('webpack')

const { VueLoaderPlugin } = require('vue-loader')
const MiniCssExtractPlugin = require('mini-css-extract-plugin')
const FriendlyErrorsWebpackPlugin = require('friendly-errors-webpack-plugin')
const WebpackNotifierPlugin = require('webpack-notifier')
const ManifestPlugin = require('webpack-manifest-plugin')
const BundleAnalyzerPlugin = require('webpack-bundle-analyzer')
  .BundleAnalyzerPlugin

const hmr = process.argv.includes('--hot')
const production = process.env.NODE_ENV === 'production'
const devServerPort = parseInt(process.env.DEV_SERVER_PORT || '8080', 10)
const devServerUrl = process.env.DEV_SERVER_URL || 'http://localhost:8080'

const publicPathFolder = production ? '/dist/' : '/build/'
const publicPath = hmr ? `${devServerUrl}${publicPathFolder}` : publicPathFolder

function getEntryConfig(name, analyzerPort, alias = {}) {
  let plugins = [
    new VueLoaderPlugin(),
    new webpack.IgnorePlugin(/jsdom$/),
    new webpack.HashedModuleIdsPlugin(), // so that file hashes don't change unexpectedly
    new webpack.optimize.AggressiveMergingPlugin({
      minSizeReduce: 2,
      moveToParents: true,
    }),
    new FriendlyErrorsWebpackPlugin(),
    new WebpackNotifierPlugin({ onlyOnError: true }),
    new MiniCssExtractPlugin({
      filename: production ? 'css/[name].[chunkhash].css' : 'css/[name].css'
    }),
    new ManifestPlugin({
      fileName: `manifest-${name}.json`,
      publicPath,
      writeToFileEmit: true
    })
  ]

  // if (production) {
  //   plugins.push(
  //     ...[
  //       new BundleAnalyzerPlugin({
  //         analyzerPort
  //       })
  //     ]
  //   )
  // }

  let postcssPlugins = [require('autoprefixer')()]

  if (production) {
    postcssPlugins.push(require('cssnano')({ preset: ['default', { discardComments: { removeAll: true }, svgo: false }] }))
  }

  let cssLoaders = [
    hmr ? 'vue-style-loader' : MiniCssExtractPlugin.loader,
    {
      loader: 'css-loader',
      options: {
        sourceMap: true
      }
    },
    {
      loader: 'postcss-loader',
      options: {
        ident: 'postcss',
        sourceMap: true,
        plugins: postcssPlugins,
      }
    }
  ]

  return {
    mode: production ? 'production' : 'development',
    entry: {
      [name]: [
        `./resources/js/${name}/app.js`,
        `./resources/sass/${name}/app.scss`
      ]
    },
    output: {
      path: path.resolve(__dirname, 'public' + publicPathFolder),
      filename: production ? 'js/[name].[chunkhash].js' : 'js/[name].js',
      // filename: production ? 'js/[name].[hash].js' : 'js/[name].js',
      publicPath
    },
    module: {
      rules: [
        {
          test: /\.css$/,
          use: cssLoaders
        },
        {
          test: /\.scss$/,
          use: cssLoaders.concat([
            {
              loader: 'resolve-url-loader'
            },
            {
              loader: 'sass-loader',
              options: {
                data: '@import "resources/sass/_breakpoint.scss";',
                outputStyle: 'expanded',
                sourceMap: true
              }
            }
          ])
        },
        {
          test: /\.(js|vue)$/,
          loader: 'eslint-loader',
          enforce: 'pre'
        },
        {
          test: /\.vue$/,
          loader: 'vue-loader'
        },
        {
          test: /\.js$/,
          exclude: /node_modules/,
          loader: 'babel-loader',
          options: {
            presets: ['@babel/preset-env']
          }
        },
        {
          test: /\.(png|jpe?g|gif)$/,
          use: [
            {
              loader: 'url-loader',
              options: {
                name: path => {
                  if (!/node_modules/.test(path)) {
                    return 'images/[name].[ext]?[hash]'
                  }

                  return (
                    `images/vendor-${name}/` +
                    path
                      .replace(/\\/g, '/')
                      .replace(
                        /((.*(node_modules))|images|image|img|assets)\//g,
                        ''
                      ) +
                    '?[hash]'
                  )
                },
                limit: 4096
              }
            }
          ]
        },
        {
          test: /\.(woff2?|ttf|eot|svg|otf)$/,
          loader: 'url-loader',
          options: {
            name: path => {
              if (!/node_modules/.test(path)) {
                return 'fonts/[name].[ext]?[hash]'
              }

              return `fonts/vendor-${name}/[name].[ext]?[hash]`
            },
            limit: 4096
          }
        }
      ]
    },
    optimization: {
      splitChunks: {
        chunks: 'all',
        maxInitialRequests: Infinity,
        minSize: 0,
        cacheGroups: {
          vueVendor: {
            test: /[\\/]node_modules[\\/](vue|vue-router|vee-validate)[\\/]/,
            name: `vendor-vue-${name}`
          },
          utilityVendor: {
            test: /[\\/]node_modules[\\/](axios|lodash|noty|sweetalert2)[\\/]/,
            name: `vendor-util-${name}`
          },
          bootstrapVendor: {
            test: /[\\/]node_modules[\\/](bootstrap-vue)[\\/]/,
            name: `vendor-bootstrap-${name}`
          },
          vendor: {
            test: /[\\/]node_modules[\\/](!vue)(!vue-router)(!vee-validate)(!bootstrap-vue)(!lodash)(!axios)(!noty)(!sweetalert2)[\\/]/,
            // test: /\/node_modules\/((?!vue|vue-router|vee-validate|bootstrap-vue|lodash|axios|noty|sweetalert2).*)\//,
            name: `vendor-${name}`,
          }
          // vendor: {
          //   test: /node_modules.*\.js$/,
          //   name: `vendor-${name}`,
          //   chunks: 'initial'
          // }
        }
      }
    },
    plugins,
    resolve: {
      extensions: ['.js', '.vue', '.json'],
      alias: Object.assign(
        {
          sweetalert2$: 'sweetalert2/dist/sweetalert2.js'
        },
        {'@': path.resolve(__dirname, 'resources/js')},
        {'@sass': path.resolve(__dirname, 'resources/sass')},
        alias
      )
    },
    externals: {
      jquery: 'jQuery',
      'popper.js': 'Popper'
    },
    devtool: production ? 'source-map' : 'cheap-module-eval-source-map',
    devServer: {
      contentBase: path.resolve(__dirname, 'public'),
      headers: {
        'Access-Control-Allow-Origin': '*'
      },
      watchOptions: {
        poll: 1200,
        aggregateTimeout: 600,
        ignored: ['files/**/*.js', 'node_modules']
      },
      historyApiFallback: true,
      disableHostCheck: true,
      compress: true,
      noInfo: true,
      quiet: true,
      port: devServerPort
    }
  }
}

module.exports = [
  getEntryConfig('frontend', 8888, {
    // vue$: 'vue/dist/vue.esm.js'
    vue$: production ? 'vue/dist/vue.runtime.min.js' : 'vue/dist/vue.runtime.js'
  }),
  getEntryConfig('backend', 8889)
]
