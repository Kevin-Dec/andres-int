<div class="container-fluid mt-3">
  <!-- Título -->
  <h4 class="text-center">Resultados Obtenidos</h4>
  <hr>

  <!-- Indicador de carga animado -->
  <div class="text-center mt-4">
      <div class="processing-animation">
          <div class="dot"></div>
          <div class="dot"></div>
          <div class="dot"></div>
      </div>
      <span class="fs-5 d-block mt-2">Estimado usuario, al redimencionar el área del proyecto, los datos ser procesarán para determinar la categorización del proyecto, porfavor consulta nuevamente en breve.</span>
  </div>

  <!-- Botón para consultar nuevamente -->
  <div class="text-center mt-4">
      <button class="btn btn-primary" id="retryButton">Consultar Nuevamente</button>
  </div>
</div>

<!-- Estilos para la animación -->
<style>
  .processing-animation {
      display: flex;
      justify-content: center;
      gap: 8px;
  }

  .processing-animation .dot {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      background-color: #007bff;
      animation: bounce 1.5s infinite ease-in-out;
  }

  .processing-animation .dot:nth-child(2) {
      animation-delay: 0.2s;
  }

  .processing-animation .dot:nth-child(3) {
      animation-delay: 0.4s;
  }

  @keyframes bounce {
      0%, 80%, 100% {
          transform: scale(0);
      }
      40% {
          transform: scale(1);
      }
  }
</style>
