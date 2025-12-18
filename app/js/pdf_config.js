// --- FUENTE ÚNICA DE VERDAD PARA EL DISEÑO DE LA HOJA DE RESPUESTAS ---
// --- v6: Plantilla Unificada (Coordenadas Relativas al Área de Escaneo) ---
// Todas las coordenadas (X, Y) son relativas a la esquina superior izquierda del área 
// delimitada por los marcadores. El `OUTER_MARGIN` solo se usa en el generador de PDF
// para posicionar esta plantilla completa sobre el papel A4.

const PDF_CONFIG = {
    // --- Propiedades del Papel Físico ---
    ORIENTATION: 'landscape',
    UNIT: 'mm',
    FORMAT: 'a4',
    PAGE_WIDTH: 297,
    PAGE_HEIGHT: 210,
    OUTER_MARGIN: 10, // Margen para estampar la plantilla

    // --- Dimensiones de la Plantilla (Área de Escaneo) ---
    TEMPLATE_WIDTH: 277,  // 297 - (2 * 10)
    TEMPLATE_HEIGHT: 190, // 210 - (2 * 10)
    
    // --- Diseño Relativo dentro de la Plantilla ---
    MARKER_SIZE: 5,
    GRID_TEXT_OFFSET: 7,

    WORK_AREA_X_START: 10,  // Antes: 20. Ahora: 20 - 10 = 10
    WORK_AREA_Y_START: 10,  // Antes: 20. Ahora: 20 - 10 = 10
    WORK_AREA_WIDTH: 257,   // No cambia
    WORK_AREA_HEIGHT: 170,  // No cambia
    
    COLUMN_WIDTH: 85.66,

    CONTENT_TOP_Y: 30, // Antes: 40. Ahora: 40 - 10 = 30

    // --- Coordenadas Relativas: CÓDIGO ---
    CODE_TITLE_Y: 30, // Antes: 40. Ahora: 40 - 10 = 30
    CODE_GRID_START_X: 25, // Antes: 35. Ahora: 35 - 10 = 25
    CODE_GRID_START_Y: 37, // Antes: 47. Ahora: 47 - 10 = 37
    CODE_CIRCLE_RADIUS: 2.5,
    CODE_Y_STEP: 6.5,
    CODE_X_STEP: 7.5,
    
    // --- Coordenadas Relativas: RESPUESTAS ---
    ANSWERS_TITLE_Y: 30, // Antes: 40. Ahora: 40 - 10 = 30
    ANSWERS_GRID_COL2_START_X: 95.66,  // Antes: 105.66. Ahora: 105.66 - 10 = 95.66
    ANSWERS_GRID_COL3_START_X: 181.32, // Antes: 191.32. Ahora: 191.32 - 10 = 181.32
    ANSWERS_GRID_START_Y: 37, // Antes: 47. Ahora: 47 - 10 = 37
    ANSWER_QUESTION_NUM_X_OFFSET: 5,
    ANSWER_OPTIONS_START_X_OFFSET: 25,
    ANSWER_CIRCLE_RADIUS: 2.2,
    ANSWER_Y_STEP: 6,
    ANSWER_X_STEP: 9,
    QUESTIONS_PER_COL: 20,
    
    TEXT_COLOR: 0
};
