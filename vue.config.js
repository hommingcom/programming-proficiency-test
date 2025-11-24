const path = require('path');

module.exports = {
  // Opciones de vue-cli
  devServer: {
    host: '0.0.0.0',
    port: 8080
  },
  // Necesario para que Vuetify se transpile correctamente en algunos entornos
  transpileDependencies: ['vuetify'],
  configureWebpack: {
    watch: true,
    watchOptions: {
      poll: 1000, // Revisa cambios cada segundo
    },
    resolve: {
      alias: {
        '@': path.join(__dirname, 'resources/'),
      },
    },
  },
  // Asegúrate de que el servidor de desarrollo busque el index.html en la carpeta public
  chainWebpack: config => {
    config.plugin('html').tap(args => {
      args[0].template = './public/index.html';
      return args;
    });
  }
};
