import './frame';
import './panorama';
import './home';
import './place';

if (document.querySelector('[data-atlas], [data-mini-map]')) {
    import('./atlas');
}
