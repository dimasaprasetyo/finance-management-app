// vite.config.js
import { defineConfig } from "file:///D:/Kerja/Pribadi/finance-management-app/node_modules/.pnpm/vite@5.4.2_@types+node@24.10.0_sass@1.76.0_terser@5.44.1/node_modules/vite/dist/node/index.js";
import laravel from "file:///D:/Kerja/Pribadi/finance-management-app/node_modules/.pnpm/laravel-vite-plugin@1.0.5_v_191a7c8235a287f93522f8b3c7926172/node_modules/laravel-vite-plugin/dist/index.js";
import html from "file:///D:/Kerja/Pribadi/finance-management-app/node_modules/.pnpm/@rollup+plugin-html@1.0.3_rollup@4.52.5/node_modules/@rollup/plugin-html/dist/es/index.js";
import { glob } from "file:///D:/Kerja/Pribadi/finance-management-app/node_modules/.pnpm/glob@10.4.5/node_modules/glob/dist/esm/index.js";
function GetFilesArray(query) {
  return glob.sync(query);
}
var pageJsFiles = GetFilesArray("resources/assets/js/*.js");
var vendorJsFiles = GetFilesArray("resources/assets/vendor/js/*.js");
var LibsJsFiles = GetFilesArray("resources/assets/vendor/libs/**/*.js");
var CoreScssFiles = GetFilesArray("resources/assets/vendor/scss/**/!(_)*.scss");
var LibsScssFiles = GetFilesArray("resources/assets/vendor/libs/**/!(_)*.scss");
var LibsCssFiles = GetFilesArray("resources/assets/vendor/libs/**/*.css");
var FontsScssFiles = GetFilesArray("resources/assets/vendor/fonts/**/!(_)*.scss");
var vite_config_default = defineConfig({
  plugins: [
    laravel({
      input: [
        "resources/css/app.css",
        "resources/assets/css/demo.css",
        "resources/js/app.js",
        ...pageJsFiles,
        ...vendorJsFiles,
        ...LibsJsFiles,
        ...CoreScssFiles,
        ...LibsScssFiles,
        ...LibsCssFiles,
        ...FontsScssFiles
      ],
      refresh: ["resources/routes/**", "routes/**", "resources/views/**", "resources/menu/**"]
    }),
    html()
  ]
});
export {
  vite_config_default as default
};
//# sourceMappingURL=data:application/json;base64,ewogICJ2ZXJzaW9uIjogMywKICAic291cmNlcyI6IFsidml0ZS5jb25maWcuanMiXSwKICAic291cmNlc0NvbnRlbnQiOiBbImNvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9kaXJuYW1lID0gXCJEOlxcXFxLZXJqYVxcXFxQcmliYWRpXFxcXGZpbmFuY2UtbWFuYWdlbWVudC1hcHBcIjtjb25zdCBfX3ZpdGVfaW5qZWN0ZWRfb3JpZ2luYWxfZmlsZW5hbWUgPSBcIkQ6XFxcXEtlcmphXFxcXFByaWJhZGlcXFxcZmluYW5jZS1tYW5hZ2VtZW50LWFwcFxcXFx2aXRlLmNvbmZpZy5qc1wiO2NvbnN0IF9fdml0ZV9pbmplY3RlZF9vcmlnaW5hbF9pbXBvcnRfbWV0YV91cmwgPSBcImZpbGU6Ly8vRDovS2VyamEvUHJpYmFkaS9maW5hbmNlLW1hbmFnZW1lbnQtYXBwL3ZpdGUuY29uZmlnLmpzXCI7aW1wb3J0IHsgZGVmaW5lQ29uZmlnIH0gZnJvbSAndml0ZSc7XG5pbXBvcnQgbGFyYXZlbCBmcm9tICdsYXJhdmVsLXZpdGUtcGx1Z2luJztcbmltcG9ydCBodG1sIGZyb20gJ0Byb2xsdXAvcGx1Z2luLWh0bWwnO1xuaW1wb3J0IHsgZ2xvYiB9IGZyb20gJ2dsb2InO1xuXG4vKipcbiAqIEdldCBGaWxlcyBmcm9tIGEgZGlyZWN0b3J5XG4gKiBAcGFyYW0ge3N0cmluZ30gcXVlcnlcbiAqIEByZXR1cm5zIGFycmF5XG4gKi9cbmZ1bmN0aW9uIEdldEZpbGVzQXJyYXkocXVlcnkpIHtcbiAgcmV0dXJuIGdsb2Iuc3luYyhxdWVyeSk7XG59XG4vKipcbiAqIEpzIEZpbGVzXG4gKi9cbi8vIFBhZ2UgSlMgRmlsZXNcbmNvbnN0IHBhZ2VKc0ZpbGVzID0gR2V0RmlsZXNBcnJheSgncmVzb3VyY2VzL2Fzc2V0cy9qcy8qLmpzJyk7XG5cbi8vIFByb2Nlc3NpbmcgVmVuZG9yIEpTIEZpbGVzXG5jb25zdCB2ZW5kb3JKc0ZpbGVzID0gR2V0RmlsZXNBcnJheSgncmVzb3VyY2VzL2Fzc2V0cy92ZW5kb3IvanMvKi5qcycpO1xuXG4vLyBQcm9jZXNzaW5nIExpYnMgSlMgRmlsZXNcbmNvbnN0IExpYnNKc0ZpbGVzID0gR2V0RmlsZXNBcnJheSgncmVzb3VyY2VzL2Fzc2V0cy92ZW5kb3IvbGlicy8qKi8qLmpzJyk7XG5cbi8qKlxuICogU2NzcyBGaWxlc1xuICovXG4vLyBQcm9jZXNzaW5nIENvcmUsIFRoZW1lcyAmIFBhZ2VzIFNjc3MgRmlsZXNcbmNvbnN0IENvcmVTY3NzRmlsZXMgPSBHZXRGaWxlc0FycmF5KCdyZXNvdXJjZXMvYXNzZXRzL3ZlbmRvci9zY3NzLyoqLyEoXykqLnNjc3MnKTtcblxuLy8gUHJvY2Vzc2luZyBMaWJzIFNjc3MgJiBDc3MgRmlsZXNcbmNvbnN0IExpYnNTY3NzRmlsZXMgPSBHZXRGaWxlc0FycmF5KCdyZXNvdXJjZXMvYXNzZXRzL3ZlbmRvci9saWJzLyoqLyEoXykqLnNjc3MnKTtcbmNvbnN0IExpYnNDc3NGaWxlcyA9IEdldEZpbGVzQXJyYXkoJ3Jlc291cmNlcy9hc3NldHMvdmVuZG9yL2xpYnMvKiovKi5jc3MnKTtcblxuLy8gUHJvY2Vzc2luZyBGb250cyBTY3NzIEZpbGVzXG5jb25zdCBGb250c1Njc3NGaWxlcyA9IEdldEZpbGVzQXJyYXkoJ3Jlc291cmNlcy9hc3NldHMvdmVuZG9yL2ZvbnRzLyoqLyEoXykqLnNjc3MnKTtcblxuZXhwb3J0IGRlZmF1bHQgZGVmaW5lQ29uZmlnKHtcbiAgcGx1Z2luczogW1xuICAgIGxhcmF2ZWwoe1xuICAgICAgaW5wdXQ6IFtcbiAgICAgICAgJ3Jlc291cmNlcy9jc3MvYXBwLmNzcycsXG4gICAgICAgICdyZXNvdXJjZXMvYXNzZXRzL2Nzcy9kZW1vLmNzcycsXG4gICAgICAgICdyZXNvdXJjZXMvanMvYXBwLmpzJyxcbiAgICAgICAgLi4ucGFnZUpzRmlsZXMsXG4gICAgICAgIC4uLnZlbmRvckpzRmlsZXMsXG4gICAgICAgIC4uLkxpYnNKc0ZpbGVzLFxuICAgICAgICAuLi5Db3JlU2Nzc0ZpbGVzLFxuICAgICAgICAuLi5MaWJzU2Nzc0ZpbGVzLFxuICAgICAgICAuLi5MaWJzQ3NzRmlsZXMsXG4gICAgICAgIC4uLkZvbnRzU2Nzc0ZpbGVzXG4gICAgICBdLFxuICAgICAgcmVmcmVzaDogWydyZXNvdXJjZXMvcm91dGVzLyoqJywgJ3JvdXRlcy8qKicsICdyZXNvdXJjZXMvdmlld3MvKionLCAncmVzb3VyY2VzL21lbnUvKionXVxuICAgIH0pLFxuICAgIGh0bWwoKVxuICBdXG59KTtcbiJdLAogICJtYXBwaW5ncyI6ICI7QUFBK1MsU0FBUyxvQkFBb0I7QUFDNVUsT0FBTyxhQUFhO0FBQ3BCLE9BQU8sVUFBVTtBQUNqQixTQUFTLFlBQVk7QUFPckIsU0FBUyxjQUFjLE9BQU87QUFDNUIsU0FBTyxLQUFLLEtBQUssS0FBSztBQUN4QjtBQUtBLElBQU0sY0FBYyxjQUFjLDBCQUEwQjtBQUc1RCxJQUFNLGdCQUFnQixjQUFjLGlDQUFpQztBQUdyRSxJQUFNLGNBQWMsY0FBYyxzQ0FBc0M7QUFNeEUsSUFBTSxnQkFBZ0IsY0FBYyw0Q0FBNEM7QUFHaEYsSUFBTSxnQkFBZ0IsY0FBYyw0Q0FBNEM7QUFDaEYsSUFBTSxlQUFlLGNBQWMsdUNBQXVDO0FBRzFFLElBQU0saUJBQWlCLGNBQWMsNkNBQTZDO0FBRWxGLElBQU8sc0JBQVEsYUFBYTtBQUFBLEVBQzFCLFNBQVM7QUFBQSxJQUNQLFFBQVE7QUFBQSxNQUNOLE9BQU87QUFBQSxRQUNMO0FBQUEsUUFDQTtBQUFBLFFBQ0E7QUFBQSxRQUNBLEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxRQUNILEdBQUc7QUFBQSxNQUNMO0FBQUEsTUFDQSxTQUFTLENBQUMsdUJBQXVCLGFBQWEsc0JBQXNCLG1CQUFtQjtBQUFBLElBQ3pGLENBQUM7QUFBQSxJQUNELEtBQUs7QUFBQSxFQUNQO0FBQ0YsQ0FBQzsiLAogICJuYW1lcyI6IFtdCn0K
