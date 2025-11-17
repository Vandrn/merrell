const departamentosPorPais = {
  "El Salvador": [
    "Ahuachapán", "Santa Ana", "Sonsonate", "Chalatenango", "La Libertad", "San Salvador", "Cuscatlán", "La Paz", "Cabañas", "San Vicente", "Usulután", "San Miguel", "Morazán", "La Unión"
  ],
  "Guatemala": [
    "Alta Verapaz", "Baja Verapaz", "Chimaltenango", "Chiquimula", "El Progreso", "Escuintla", "Guatemala", "Huehuetenango", "Izabal", "Jalapa", "Jutiapa", "Petén", "Quetzaltenango", "Quiché", "Retalhuleu", "Sacatepéquez", "San Marcos", "Santa Rosa", "Sololá", "Suchitepéquez", "Totonicapán", "Zacapa"
  ],
  "Costa Rica": [
    "San José", "Alajuela", "Cartago", "Heredia", "Guanacaste", "Puntarenas", "Limón"
  ],
  "Panamá": [
    "Bocas del Toro", "Coclé", "Colón", "Chiriquí", "Darién", "Herrera", "Los Santos", "Panamá", "Veraguas", "Panamá Oeste"
  ]
};

document.getElementById('pais').addEventListener('change', function() {
  const pais = this.value;
  const departamentoSelect = document.getElementById('ciudad');
  departamentoSelect.innerHTML = '<option value="">Seleccione un departamento</option>';
  if (departamentosPorPais[pais]) {
    departamentosPorPais[pais].forEach(dep => {
      const option = document.createElement('option');
      option.value = dep;
      option.textContent = dep;
      departamentoSelect.appendChild(option);
    });
  }
});
