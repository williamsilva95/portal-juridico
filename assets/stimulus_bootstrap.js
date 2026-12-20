import { startStimulusApp } from '@symfony/stimulus-bundle';
import ProcessosController from './controllers/processos_controller.js';

const app = startStimulusApp();

app.register('processos', ProcessosController);
