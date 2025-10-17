require('./bootstrap');
var Turbolinks = require("turbolinks")
Turbolinks.start()
Turbolinks.clearCache()
document.addEventListener('turbolinks:load', () => {
	window.livewire.rescan()
})
