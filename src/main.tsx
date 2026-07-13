import { createRoot } from 'react-dom/client';
import { ProjectFilter } from './components/ProjectFilter';
import './styles.css';

// PHP owns the document; React enhances this one deliberate island.
const mountPoint = document.getElementById('project-filter');
if (mountPoint) {
  createRoot(mountPoint).render(<ProjectFilter />);
}
