'use strict';

// Packages
const sassLibrary = require('sass');

module.exports = function(grunt) {

  // load tasks
  grunt.loadNpmTasks('grunt-sass');
  grunt.loadNpmTasks('@lodder/grunt-postcss');
  grunt.loadNpmTasks('grunt-contrib-concat');
  grunt.loadNpmTasks('grunt-contrib-uglify-es');
  grunt.loadNpmTasks('grunt-wp-i18n');
  grunt.loadNpmTasks('grunt-cssjanus');

  grunt.initConfig({
    pkg: grunt.file.readJSON('package.json'),
    sass: {
      default: {
        options : {
          implementation: sassLibrary,
          style : 'expanded',
          sourceMap: true
        },
        files: {
          'style.css':'scss/style.scss',
        }
      }
    },
    postcss: {
      options: {
        map: true,
        processors: [
          require('autoprefixer')(),
        ]
      },
      dist: {
        files: [{
          src: ['style.css', 'style.css'],
        }]
      }
    },
    concat: {
      default: {
        files: {
          'js/combined-min.js' : [
            'js/skip-link-focus-fix.js',
            'js/jquery.fitvids.js',
            'js/navigation.js'
          ]
        },
      }
    },
    uglify: {
      options: {
        mangle: {
          reserved: ['jQuery']
        },
        drop_console: false,
        drop_debugger: false
      },
      default: {
        files: {
          'js/combined-min.js': 'js/combined-min.js',
        }
      }
    },
    // https://www.npmjs.org/package/grunt-wp-i18n
    makepot: {
      target: {
        options: {
          domainPath: '/languages/',    // Where to save the POT file.
          potFilename: 'govpress.pot',   // Name of the POT file.
          type: 'wp-theme'  // Type of project (wp-plugin or wp-theme).
        }
      }
    },
    cssjanus: {
      theme: {
        options: {
          swapLtrRtlInUrl: false
        },
        files: [{ src: 'style.css', dest: 'style-rtl.css'}]
      }
    }
  });
  
  grunt.registerTask( 'default', [
    'sass',
    'postcss'
  ]);
  
  grunt.registerTask( 'release', [
    'sass',
    'postcss',
    'concat',
    'uglify',
    'makepot',
    'cssjanus'
  ]);

};
