import gulp from 'gulp';
import concat from 'gulp-concat';
import uglify from 'gulp-uglify-es';
import errorHandler from '../lib/errorHandler.js';
import browserSync from 'browser-sync';
import config from './config.js';

/**
 * Compile scripts.
 */
// console.log(config.scripts.src);

export function scripts() {
  // console.log(`${config.scripts.src}/swiper.bundle.min.js`);
  // console.log(`${config.scripts.src}/site.js`);

  return gulp.src([
    // `${config.scripts.src}/swiper.bundle.min.js`,
    `${config.scripts.src}/site.js`,
  ], { allowEmpty: true }) 
  .pipe(concat('site.min.js'))
  .on('error', (err) => {
    console.error('Klaida:', err);
  })
  .pipe(uglify.default())
  .pipe(gulp.dest(config.scripts.dest))
  .pipe(browserSync.stream({ match: '**/*.js' }));
}


export default scripts;