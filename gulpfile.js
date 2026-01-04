// import gulp from 'gulp';
// import { styles, scripts } from './gulp_tasks/index.js';

// const build = gulp.parallel(styles, scripts);

// const watch = () => {
//     gulp.watch('./assets/src/styles/**', styles);
//     gulp.watch('./assets/src/scripts/**', scripts);
// };

// export default gulp.series(build, watch);

import gulp from 'gulp';
import { styles, scripts } from './gulp_tasks/index.js';
// import browserSync from 'browser-sync';

// const server = browserSync.create();

// const reload = (done) => {
//     server.reload();
//     done();
// // };
// const watch = () => {
//     gulp.watch('./assets/src/styles/**', gulp.series(styles));
//     gulp.watch('./assets/src/scripts/**', gulp.series(scripts));
//     // gulp.watch('./**/*.php', reload);
// };

// const build = gulp.parallel(styles, scripts);

// // export default gulp.series(build, serve, watch);
// export default gulp.series(build, watch);

const paths = {
  styles: './assets/src/styles/**/*.{scss,css}',
  scripts: './assets/src/scripts/**/*.{js,ts}'
};

export const watch = () => {
  gulp.watch(paths.styles, styles);
  gulp.watch(paths.scripts, scripts);
};

export const build = gulp.parallel(styles, scripts);

export default gulp.series(build, watch);