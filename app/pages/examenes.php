<!-- Estilos CSS -->
<style>
    .layout-wrapper { display: flex; height: calc(100vh - 56px); }
    .exam-sidebar { width: 350px; min-width: 350px; overflow-y: auto; border-right: 1px solid #dee2e6; transition: all 0.3s ease; }
    .exam-sidebar.collapsed { margin-left: -350px; }
    .exam-content { flex-grow: 1; overflow-y: auto; padding: 1.5rem; }
    .toggle-sidebar-btn { position: absolute; top: 15px; left: 15px; z-index: 10; }
</style>

<!-- Layout principal y Modales (completos) -->
<div class="layout-wrapper">
    <button id="toggle-sidebar" class="btn btn-sm btn-secondary toggle-sidebar-btn" title="Ocultar/Mostrar lista"><i class="fas fa-bars"></i></button>
    <div id="exam-sidebar" class="exam-sidebar bg-light">
        <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0">Mis Exámenes</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#examenModal"><i class="fas fa-plus"></i></button>
        </div>
        <div id="examenes-list" class="list-group list-group-flush"></div>
    </div>
    <div id="exam-content-view" class="exam-content">
        <div class="text-center h-100 d-flex flex-column justify-content-center align-items-center">
            <i class="fas fa-arrow-left fa-2x text-muted mb-2"></i>
            <h4 class="text-muted">Selecciona un examen</h4>
        </div>
    </div>
</div>
<div class="modal fade" id="examenModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Examen</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="examenForm"><div class="modal-body"><input type="hidden" name="id"><div class="mb-3"><label>Título</label><input type="text" class="form-control" name="titulo" required></div><div class="row"><div class="col-md-6"><label>Nota Mínima</label><input type="number" class="form-control" name="nota_minima" value="0"></div><div class="col-md-6"><label>Nota Máxima</label><input type="number" class="form-control" name="nota_maxima" value="20"></div></div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Guardar</button></div></form></div></div></div>
<div class="modal fade" id="categoriaModal" tabindex="-1"><div class="modal-dialog"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Categoría</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="categoriaForm"><div class="modal-body"><input type="hidden" name="id"><input type="hidden" name="examen_id"><div class="mb-3"><label>Nombre</label><input type="text" class="form-control" name="nombre" required></div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Guardar</button></div></form></div></div></div>
<div class="modal fade" id="preguntaModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Pregunta</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="preguntaForm" enctype="multipart/form-data"><div class="modal-body"><input type="hidden" name="id"><input type="hidden" name="categoria_id"><div class="mb-3"><label>Texto</label><textarea name="texto" class="form-control" rows="3" required></textarea></div><div class="mb-3"><label>Imagen (Opcional)</label><input type="file" name="imagen" class="form-control"></div><hr><label class="form-label">Alternativas (Marque la correcta)</label><div id="alternativas-container"></div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Guardar</button></div></form></div></div></div>

<div class="modal fade" id="editPreguntaModal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Editar Pregunta</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="editPreguntaForm" enctype="multipart/form-data"><div class="modal-body"><input type="hidden" name="id" id="edit-pregunta-id"><input type="hidden" name="categoria_id" id="edit-pregunta-categoria-id"><div class="mb-3"><label>Texto</label><textarea name="texto" id="edit-pregunta-texto" class="form-control" rows="3" required></textarea></div><div class="mb-3"><label>Imagen Actual</label><div id="edit-pregunta-imagen-actual"></div><label>Nueva Imagen (Opcional)</label><input type="file" name="imagen" class="form-control"></div><hr><label class="form-label">Alternativas (Marque la correcta)</label><div id="edit-alternativas-container"></div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Guardar Cambios</button></div></form></div></div></div>

<!-- Librerías JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="js/pdf_config.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // --- DECLARACIONES Y ESTADO ---
    const API_URL = 'api/examenes_api.php';
    const examenesList = document.getElementById('examenes-list');
    const examContentView = document.getElementById('exam-content-view');
    let currentExamenId = null;
    const examenModal = new bootstrap.Modal(document.getElementById('examenModal'));
    const categoriaModal = new bootstrap.Modal(document.getElementById('categoriaModal'));
    const preguntaModal = new bootstrap.Modal(document.getElementById('preguntaModal'));
    const editPreguntaModal = new bootstrap.Modal(document.getElementById('editPreguntaModal'));

    // --- CARGA INICIAL ---
    cargarExamenes();

    // --- MANEJO DE EVENTOS ---
    document.getElementById('toggle-sidebar').addEventListener('click', () => document.getElementById('exam-sidebar').classList.toggle('collapsed'));

    examenesList.addEventListener('click', e => {
        const item = e.target.closest('.exam-list-item');
        const deleteBtn = e.target.closest('.btn-delete-examen');
        if (deleteBtn) {
            e.stopPropagation();
            Swal.fire({ title: '¿Seguro?', text: "Se eliminará el examen y todo su contenido.", icon: 'warning', showCancelButton: true }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', deleteBtn.dataset.id);
                    fetch(`${API_URL}?action=eliminar_examen`, { method: 'POST', body: formData }).then(() => {
                        if (currentExamenId == deleteBtn.dataset.id) {
                            examContentView.innerHTML = '<div class="text-center h-100 d-flex flex-column justify-content-center align-items-center"><i class="fas fa-arrow-left fa-2x text-muted mb-2"></i><h4 class="text-muted">Selecciona un examen</h4></div>';
                        }
                        cargarExamenes();
                    });
                }
            });
        } else if (item) {
            cargarDetallesExamen(item.dataset.id);
        }
    });

    examContentView.addEventListener('click', e => {
        const addPreguntaBtn = e.target.closest('.btn-add-pregunta');
        const deletePreguntaBtn = e.target.closest('.btn-delete-pregunta');
        const editPreguntaBtn = e.target.closest('.btn-edit-pregunta'); // Moved this declaration up
        const addCategoriaBtn = e.target.closest('#btn-add-categoria');
        const deleteCategoriaBtn = e.target.closest('.btn-delete-categoria'); // New declaration
        const genHojaBtn = e.target.closest('#btn-gen-hoja');
        const genExamenBtn = e.target.closest('#btn-gen-examen');
        
        if (addPreguntaBtn) {
            const form = document.getElementById('preguntaForm');
            form.reset();
            form.querySelector('[name="categoria_id"]').value = addPreguntaBtn.dataset.categoriaId;
            const altContainer = document.getElementById('alternativas-container');
            altContainer.innerHTML = '';
            ['A', 'B', 'C', 'D', 'E'].forEach((letra, index) => {
                altContainer.innerHTML += `<div class="input-group mb-2"><div class="input-group-text"><input class="form-check-input mt-0" type="radio" name="correcta" value="${letra}" ${index === 0 ? 'checked' : ''}></div><span class="input-group-text">${letra})</span><input type="text" class="form-control" name="alt_${letra}" required></div>`;
            });
            preguntaModal.show();
        }
        
        if (deletePreguntaBtn) {
             Swal.fire({ title: '¿Seguro?', text: "Se eliminará la pregunta.", icon: 'warning', showCancelButton: true }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', deletePreguntaBtn.dataset.id);
                    formData.append('action', 'eliminar_pregunta'); // Explicitly add action
                    fetch(API_URL, { method: 'POST', body: formData })
                        .then(response => response.json())
                        .then(res => {
                            if(res.success){
                                cargarDetallesExamen(currentExamenId);
                            } else { Swal.fire('Error', res.message, 'error'); }
                        });
                }
            });
        }

        if (editPreguntaBtn) {
            cargarDetallesPreguntaParaEditar(editPreguntaBtn.dataset.id);
        }
        
        if (addCategoriaBtn) {
            const form = document.getElementById('categoriaForm');
            form.reset();
            form.querySelector('[name="examen_id"]').value = currentExamenId;
            categoriaModal.show();
        }

        if (deleteCategoriaBtn) { // New block for deleting category
            Swal.fire({ title: '¿Seguro?', text: "Se eliminará la categoría y todas sus preguntas.", icon: 'warning', showCancelButton: true }).then(result => {
                if (result.isConfirmed) {
                    const formData = new FormData();
                    formData.append('id', deleteCategoriaBtn.dataset.id);
                    formData.append('action', 'eliminar_categoria');
                    fetch(API_URL, { method: 'POST', body: formData })
                        .then(response => response.json())
                        .then(res => {
                            if(res.success){
                                cargarDetallesExamen(currentExamenId);
                            } else { Swal.fire('Error', res.message, 'error'); }
                        });
                }
            });
        }
        
        if (genHojaBtn) generarHojaRespuestasPDF();
        if (genExamenBtn) generarExamenPDF();
    });
    
    document.getElementById('examenForm').addEventListener('submit', async e => { e.preventDefault(); const fd = new FormData(e.target); await fetch(`${API_URL}?action=crear_examen`, { method: 'POST', body: fd }); examenModal.hide(); cargarExamenes(); });
    document.getElementById('categoriaForm').addEventListener('submit', async e => { e.preventDefault(); const fd = new FormData(e.target); await fetch(`${API_URL}?action=crear_categoria`, { method: 'POST', body: fd }); categoriaModal.hide(); cargarDetallesExamen(currentExamenId); });
    document.getElementById('preguntaForm').addEventListener('submit', async e => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const alternativas = [];
        ['A', 'B', 'C', 'D', 'E'].forEach(letra => {
            alternativas.push({ letra: letra, texto: formData.get(`alt_${letra}`), es_correcta: formData.get('correcta') === letra ? 1 : 0 });
            formData.delete(`alt_${letra}`);
        });
        formData.delete('correcta');
        formData.append('alternativas', JSON.stringify(alternativas));
        formData.append('action', 'crear_pregunta'); // Explicitly set action for API
        await fetch(API_URL, { method: 'POST', body: formData });
        preguntaModal.hide();
        cargarDetallesExamen(currentExamenId);
    });

    document.getElementById('editPreguntaForm').addEventListener('submit', async e => {
        e.preventDefault();
        const formData = new FormData(e.target);
        const preguntaId = formData.get('id');
        const categoriaId = formData.get('categoria_id'); // Ensure categoria_id is passed if needed for backend validation or logic
        const alternativas = [];
        // Collect alternatives for editing
        const altContainers = document.querySelectorAll('#edit-alternativas-container .input-group');
        altContainers.forEach(container => {
            const letra = container.querySelector('span').textContent.replace(')', '');
            const texto = container.querySelector('input[type="text"]').value;
            const es_correcta = container.querySelector('input[type="radio"]').checked ? 1 : 0;
            alternativas.push({ letra, texto, es_correcta });
        });

        formData.delete('alternativas'); // Remove if already exists
        formData.append('alternativas', JSON.stringify(alternativas));
        formData.append('action', 'editar_pregunta'); // Explicitly set action for API

        await fetch(API_URL, { method: 'POST', body: formData });
        editPreguntaModal.hide();
        cargarDetallesExamen(currentExamenId);
    });

    async function cargarDetallesPreguntaParaEditar(preguntaId) {
        const response = await fetch(`${API_URL}?action=obtener_pregunta_para_editar&id=${preguntaId}`);
        const result = await response.json();

        if (result.success) {
            const pregunta = result.data;
            document.getElementById('edit-pregunta-id').value = pregunta.id;
            document.getElementById('edit-pregunta-categoria-id').value = pregunta.categoria_id;
            document.getElementById('edit-pregunta-texto').value = pregunta.texto;

            const imgActualContainer = document.getElementById('edit-pregunta-imagen-actual');
            imgActualContainer.innerHTML = '';
            if (pregunta.imagen_base64) {
                const img = document.createElement('img');
                img.src = `data:image/jpeg;base64,${pregunta.imagen_base64}`; // Assuming JPEG, adjust if needed
                img.style.maxWidth = '100px';
                img.style.maxHeight = '100px';
                img.classList.add('mb-2');
                imgActualContainer.appendChild(img);
            } else {
                imgActualContainer.innerHTML = '<small class="text-muted">No hay imagen.</small>';
            }

            const altContainer = document.getElementById('edit-alternativas-container');
            altContainer.innerHTML = '';
            pregunta.alternativas.forEach(alt => {
                altContainer.innerHTML += `
                    <div class="input-group mb-2">
                        <div class="input-group-text">
                            <input class="form-check-input mt-0" type="radio" name="correcta" value="${alt.letra}" ${alt.es_correcta ? 'checked' : ''}>
                        </div>
                        <span class="input-group-text">${alt.letra})</span>
                        <input type="text" class="form-control" name="alt_${alt.letra}" value="${alt.texto}" required>
                    </div>
                `;
            });
            editPreguntaModal.show();
        } else {
            Swal.fire('Error', result.message, 'error');
        }
    }

    async function cargarExamenes() {
        const response = await fetch(`${API_URL}?action=listar_examenes`);
        const result = await response.json();
        examenesList.innerHTML = '';
        if (result.success && result.data.length > 0) {
            result.data.forEach(examen => {
                const item = document.createElement('a');
                item.href = '#';
                item.className = `list-group-item list-group-item-action exam-list-item ${examen.id == currentExamenId ? 'active' : ''}`;
                item.dataset.id = examen.id;
                item.innerHTML = `<div class="d-flex w-100 justify-content-between"><h6 class="mb-1">${examen.titulo}</h6><button class="btn btn-sm btn-outline-danger border-0 btn-delete-examen" data-id="${examen.id}"><i class="fas fa-trash"></i></button></div><small>Nota: ${examen.nota_minima} - ${examen.nota_maxima}</small>`;
                examenesList.appendChild(item);
            });
        } else {
            examenesList.innerHTML = '<div class="p-3 text-muted">No hay exámenes.</div>';
        }
    }
    async function cargarDetallesExamen(id) {
        currentExamenId = id;
        examContentView.innerHTML = '<div class="text-center p-5">Cargando...</div>';
        const response = await fetch(`${API_URL}?action=obtener_detalles_examen&id=${id}`);
        const result = await response.json();
        if (result.success) { renderExamDetails(result.data); } 
        else { examContentView.innerHTML = `<div class="alert alert-danger">${result.message}</div>`; }
        cargarExamenes();
    }
    function renderExamDetails(examen) {
        let html = `<div class="d-flex justify-content-between align-items-center mb-3"><h3>${examen.titulo}</h3><div><button class="btn btn-success" id="btn-gen-examen"><i class="fas fa-file-pdf me-2"></i>Generar Examen</button><button class="btn btn-info" id="btn-gen-hoja"><i class="fas fa-tasks me-2"></i>Generar Hoja Respuestas</button></div></div><hr><button class="btn btn-primary mb-3" id="btn-add-categoria"><i class="fas fa-plus me-2"></i>Añadir Categoría</button>`;
        if (examen.categorias && examen.categorias.length > 0) {
            examen.categorias.forEach(cat => {
                html += `<div class="card mb-3"><div class="card-header d-flex justify-content-between"><strong>${cat.nombre}</strong><div><button class="btn btn-outline-primary btn-sm btn-add-pregunta" data-categoria-id="${cat.id}"><i class="fas fa-plus"></i></button><button class="btn btn-outline-danger btn-sm ms-2 btn-delete-categoria" data-id="${cat.id}"><i class="fas fa-trash"></i></button></div></div><ul class="list-group list-group-flush">`;
                if (cat.preguntas && cat.preguntas.length > 0) {
                    cat.preguntas.forEach((p, i) => {
                        html += `<li class="list-group-item"><div class="d-flex justify-content-between"><strong>${i + 1}. ${p.texto}</strong><div><button class="btn btn-sm btn-outline-info border-0 btn-edit-pregunta me-2" data-id="${p.id}"><i class="fas fa-pencil-alt"></i></button><button class="btn btn-sm btn-outline-danger border-0 btn-delete-pregunta" data-id="${p.id}"><i class="fas fa-times"></i></button></div></div><ul>`;
                        p.alternativas.forEach(a => { html += `<li class="${a.es_correcta ? 'text-success fw-bold' : ''}">${a.letra}) ${a.texto}</li>`; });
                        html += `</ul></li>`;
                    });
                } else { html += '<li class="list-group-item text-muted">No hay preguntas.</li>'; }
                html += `</ul></div>`;
            });
        }
        examContentView.innerHTML = html;
    }
    async function generarExamenPDF() {
        const { jsPDF } = window.jspdf;
        const response = await fetch(`${API_URL}?action=obtener_detalles_examen&id=${currentExamenId}`);
        const result = await response.json();
        if (!result.success || !result.data) { Swal.fire('Error', 'No se pudieron cargar los datos del examen.', 'error'); return; }
        const examen = result.data;

        const doc = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });
        const margin = 10;
        const pageWidth = doc.internal.pageSize.getWidth();
        const pageHeight = doc.internal.pageSize.getHeight();
        const columnWidth = (pageWidth - (margin * 3)) / 2;
        const column2X = margin + columnWidth + margin;
        
        let x = margin;
        let y = margin + 10;
        let currentColumn = 1;

        doc.setFontSize(16).text(examen.titulo, pageWidth / 2, y, { align: 'center' });
        y += 15;

        let questionCounter = 0;

        if (Array.isArray(examen.categorias)) {
            examen.categorias.forEach(cat => {
                if (y > pageHeight - margin - 10) {
                    if (currentColumn === 1) {
                        currentColumn = 2; x = column2X; y = margin + 25;
                    } else { doc.addPage(); currentColumn = 1; x = margin; y = margin + 10; }
                }
                doc.setFontSize(12).setFont(undefined, 'bold').text(cat.nombre, x, y);
                y += 7;
                doc.setFont(undefined, 'normal');

                if (Array.isArray(cat.preguntas)) {
                    cat.preguntas.forEach(p => {
                        questionCounter++;
                        const questionText = `${questionCounter}. ${p.texto}`;
                        doc.setFontSize(10);
                        const questionLines = doc.splitTextToSize(questionText, columnWidth);
                        let neededHeight = (questionLines.length * 4) + (Array.isArray(p.alternativas) ? p.alternativas.length * 5 : 0) + 4;

                        if (y + neededHeight > pageHeight - margin) {
                            if (currentColumn === 1) {
                                currentColumn = 2; x = column2X; y = margin + 25;
                            } else { doc.addPage(); currentColumn = 1; x = margin; y = margin + 10; }
                        }

                        doc.text(questionLines, x, y);
                        y += questionLines.length * 4 + 2;

                        doc.setFontSize(9);
                        if (Array.isArray(p.alternativas)) {
                            p.alternativas.forEach(a => {
                                const alternativeText = `${a.letra}) ${a.texto}`;
                                const alternativeLines = doc.splitTextToSize(alternativeText, columnWidth - 5);
                                doc.text(alternativeLines, x + 5, y);
                                y += alternativeLines.length * 4 + 1;
                            });
                        }
                        y += 4;
                    });
                }
            });
        }
        doc.output('dataurlnewwindow');
    }

    async function generarHojaRespuestasPDF() {
        const { jsPDF } = window.jspdf;
        const response = await fetch(`${API_URL}?action=obtener_detalles_examen&id=${currentExamenId}`);
        const result = await response.json();
        if (!result.success) { Swal.fire('Error', 'No se pudieron cargar los datos.', 'error'); return; }

        const totalPreguntas = (result.data && Array.isArray(result.data.categorias))
            ? result.data.categorias.reduce((sum, cat) => sum + (Array.isArray(cat.preguntas) ? cat.preguntas.length : 0), 0)
            : 0;

        const doc = new jsPDF({ orientation: PDF_CONFIG.ORIENTATION, unit: PDF_CONFIG.UNIT, format: PDF_CONFIG.FORMAT });
        const { OUTER_MARGIN: om, MARKER_SIZE: ms, PAGE_WIDTH: pw, PAGE_HEIGHT: ph } = PDF_CONFIG;

        // Dibuja los 8 marcadores de anclaje.
        doc.setFillColor(0);
        doc.rect(0, 0, ms, ms, 'F');
        doc.rect(pw - ms, 0, ms, ms, 'F');
        doc.rect(0, ph - ms, ms, ms, 'F');
        doc.rect(pw - ms, ph - ms, ms, ms, 'F');

        doc.setTextColor(0);

        // Título de la hoja
        const titleY = om + PDF_CONFIG.WORK_AREA_Y_START;
        doc.setFontSize(14).text('Hoja de Respuestas', pw / 2, titleY, { align: 'center' });
        
        // Campo para el nombre
        let y_nombre = titleY + 15;
        const nombreX = om + PDF_CONFIG.WORK_AREA_X_START;
        doc.setFontSize(12).text('Nombre:', nombreX, y_nombre);
        const lineEndX = nombreX + PDF_CONFIG.WORK_AREA_WIDTH;
        doc.setLineWidth(0.2).line(nombreX + 22, y_nombre, lineEndX, y_nombre);
        y_nombre += 8;
        doc.line(nombreX, y_nombre, lineEndX, y_nombre);

        const contentTitleY = om + PDF_CONFIG.CONTENT_TOP_Y;

        // Sección de CÓDIGO
        const codeTitleX = om + PDF_CONFIG.WORK_AREA_X_START + (PDF_CONFIG.COLUMN_WIDTH / 2);
        doc.setFontSize(10).setFont(undefined, 'bold').text('CÓDIGO', codeTitleX, contentTitleY, { align: 'center' });
        doc.setFont(undefined, 'normal');
        for (let row = 0; row < 10; row++) {
            for (let col = 0; col < 8; col++) {
                const cX = om + PDF_CONFIG.CODE_GRID_START_X + (col * PDF_CONFIG.CODE_X_STEP);
                const cY = om + PDF_CONFIG.CODE_GRID_START_Y + (row * PDF_CONFIG.CODE_Y_STEP);
                doc.circle(cX, cY, PDF_CONFIG.CODE_CIRCLE_RADIUS);
                doc.setFontSize(8).text(String(row), cX, cY, { align: 'center', baseline: 'middle' });
            }
        }

        // Sección de RESPUESTAS
        const answersTitleX = om + PDF_CONFIG.WORK_AREA_X_START + PDF_CONFIG.COLUMN_WIDTH * 2;
        doc.setFontSize(10).setFont(undefined, 'bold').text('RESPUESTAS', answersTitleX, contentTitleY, { align: 'center' });
        doc.setFont(undefined, 'normal');
        
        const letters = ['A', 'B', 'C', 'D', 'E'];
        const maxQuestions = PDF_CONFIG.QUESTIONS_PER_COL * 2;

        for (let i = 1; i <= Math.min(totalPreguntas, maxQuestions); i++) {
            const colIndex = Math.floor((i - 1) / PDF_CONFIG.QUESTIONS_PER_COL);
            const qInColIndex = (i - 1) % PDF_CONFIG.QUESTIONS_PER_COL;

            const currentX_base = om + (colIndex === 0 ? PDF_CONFIG.ANSWERS_GRID_COL2_START_X : PDF_CONFIG.ANSWERS_GRID_COL3_START_X);
            const currentY = om + PDF_CONFIG.ANSWERS_GRID_START_Y + (qInColIndex * PDF_CONFIG.ANSWER_Y_STEP);
            
            doc.setFontSize(9).text(`${i}.`, currentX_base + PDF_CONFIG.ANSWER_QUESTION_NUM_X_OFFSET, currentY, { baseline: 'middle' });
            
            letters.forEach((l, index) => {
                const cX = currentX_base + PDF_CONFIG.ANSWER_OPTIONS_START_X_OFFSET + (index * PDF_CONFIG.ANSWER_X_STEP);
                doc.circle(cX, currentY, PDF_CONFIG.ANSWER_CIRCLE_RADIUS);
                doc.setFontSize(9).text(l, cX, currentY, { align: 'center', baseline: 'middle' });
            });
        }
        
        doc.output('dataurlnewwindow');
    }
});
</script>
