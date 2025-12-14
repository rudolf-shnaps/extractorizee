import { resolve } from 'path';
import { defineConfig, splitVendorChunkPlugin } from 'vite';
import vue from '@vitejs/plugin-vue';


export default defineConfig(
	{
		plugins:
			[
				splitVendorChunkPlugin(),
				vue(
					{
						template:
							{
								transformAssetUrls:
									{
										video: [],
										source: [],
										img: [],
										image: [],
										use: []
									}
							}
					}),
			],
		resolve:
			{
				alias:
					{
						'vue': 'vue/dist/vue.esm-bundler',
					}
			},
		cacheDir: './cache',
		server:
			{
				port: 8000,
				host: '192.168.0.2',
				headers:
					{
						'Cache-Control': 'private, no-cache, no-store, must-revalidate',
						'Expires': '-1',
						'Pragma': 'no-cache'
					},
				proxy:
					{
						'^/api':
							{
								target: 'https://extractorizee',
								secure: false,
								changeOrigin: true,
							},
						'^/css':
							{
								target: 'https://extractorizee',
								secure: false,
								changeOrigin: true,
							}
					}
			},
		build:
			{
				target: 'es2015',
				outDir: '/var/www/extractorizee/www/examples/js',
				assetsDir: '',
				emptyOutDir: true,
				rollupOptions:
					{
						input:
							{
								'demo': resolve(__dirname, 'demo.html')
							},
						output:
							{
								entryFileNames: '[name].js',
								chunkFileNames: 'vendor_demo.js',
							}
					}
			},
	})