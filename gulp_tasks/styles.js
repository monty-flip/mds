import gulp from 'gulp';
import gulpSass from 'gulp-sass';
import * as sass from 'sass';
import sourcemaps from 'gulp-sourcemaps';
import cleanCSS from 'gulp-clean-css';
// import postcss from 'gulp-postcss';
// import combineMediaQuery from 'postcss-combine-media-query';
import browserSync from 'browser-sync';
import config from './config.js';

const sassCompiler = gulpSass(sass);

const styles = () => {
    return gulp.src(`${config.styles.src}/*.scss`)
    .pipe(sourcemaps.init())
    .pipe(sassCompiler().on('error', sassCompiler.logError))
    // .pipe(postcss([combineMediaQuery()])) 
    .pipe(cleanCSS())
    .pipe(sourcemaps.write('.'))
    .pipe(gulp.dest(config.styles.dest))
    .pipe(browserSync.stream({ match: '**/*.scss' }));
};

export default styles;