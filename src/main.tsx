import './index.css';
import { initRecertifyApp } from './recertifyClient.ts';

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initRecertifyApp);
} else {
  initRecertifyApp();
}
