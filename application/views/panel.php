<link rel="stylesheet" href="<?php echo URL?>public/css/usuarios.css">

<div class="container">
<div class="clearfix">&nbsp;</div>
    <div class="row">
        <div class="col">
        <h1>Monitoreo del panel</h1>
        <hr>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col">
        <form class="form-inline justify-content-center" method="post">
        <div class="form-group mb-2">
            <div class="container d-none d-sm-block">
                <div class="row">
                    <div class="col">
                        <label>Fecha</label>
                    </div>
                </div>
            </div>
        </div>
        <div class="form-group mx-sm-3 mb-2">
            <div class="container">
                <div class="row">
                    <div class="col">
                    <input type="text" name="chose_a_date" class="form-control" id="datepicker" value="<?php echo $chosen_date ?>" readonly>
                    </div>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary mb-2">Revisar</button>
        </form>
        </div>
    </div>
</div>
<div class="container">
    <div class="row">
        <div class="col text-center">
            <hr>
            <h2>Datos del <?php echo $dias[date('N',strtotime($chosen_date))-1]." ".
                                        date('j',strtotime($chosen_date))." de ".
                                        $meses[date('n',strtotime($chosen_date))-1]." de ".
                                        date('Y',strtotime($chosen_date))?></h1>
            <hr>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <div class="col">
            <div class="accordion" id="accordionExample">
            <div class="card">
                    <div class="card-header" id="headingTwo">
                    <h2 class="mb-0">
                        <button class="btn btn-light btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="true" aria-controls="collapseTwo">
                        Ángulos de inclinación del panel
                        </button>
                    </h2>
                    </div>
                    <div id="collapseTwo" class="collapse show" aria-labelledby="headingTwo" data-parent="#accordionExample">
                        <div class="card-body">
                            <canvas id="chartMotor" style="height: 370px; width: 100%;"></canvas>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingThree">
                    <h2 class="mb-0">
                        <button class="btn btn-light btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                        Gráficas de generación
                        </button>
                    </h2>
                    </div>
                    <div id="collapseThree" class="collapse show" aria-labelledby="headingThree" data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <canvas id="chartVoltage" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <canvas id="chartCurrent" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <canvas id="chartPower" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingFour">
                    <h2 class="mb-0">
                        <button class="btn btn-light btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="true" aria-controls="collapseFour">
                        Ángulos de posición del sol
                        </button>
                    </h2>
                    </div>
                    <div id="collapseFour" class="collapse show" aria-labelledby="headingFour" data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col">
                                        <canvas id="chartElevation" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                                <div class="row">
                                    <div class="col">
                                        <canvas id="chartAzimuth" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header" id="headingOne">
                    <h2 class="mb-0">
                        <button class="btn btn-light btn-block text-left" type="button" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                        Gráficas ambientales
                        </button>
                    </h2>
                    </div>
                    <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#accordionExample">
                        <div class="card-body">
                            <div class="container">
                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <canvas id="chartTemperature" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12 d-block d-lg-none">&nbsp;</div>
                                    <div class="col-12 col-lg-6">
                                        <canvas id="chartRadiation" style="height: 370px; width: 100%;">></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                                <div class="row">
                                    <div class="col-12 col-lg-6">
                                        <canvas id="chartHumidity" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12 d-block d-lg-none">&nbsp;</div>
                                    <div class="col-12 col-lg-6">
                                        <canvas id="chartPressure" style="height: 370px; width: 100%;"></canvas>
                                    </div>
                                    <div class="col-12">&nbsp;</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

  const radiation_data = {
    datasets: [{
      label: 'Radiación',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($data_array,"R");
        ?>
      ],
    }]
  };

  const radiation_config = {
    type: 'line',
    data: radiation_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Radiación',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} W/m²`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' W/m²';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Radiación',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const radiationChart = new Chart(
    document.getElementById('chartRadiation'),
    radiation_config
  );

  const temperature_data = {
    datasets: [{
      label: 'Temperatura',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($data_array,"T");
        ?>
      ],
    }]
  };

  const temperature_config = {
    type: 'line',
    data: temperature_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Temperatura',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} °C`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' °C';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Temperatura',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const temperatureChart = new Chart(
    document.getElementById('chartTemperature'),
    temperature_config
  );

  const humidity_data = {
    datasets: [{
      label: 'Humedad',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($data_array,"H");
        ?>
      ],
    }]
  };

  const humidity_config = {
    type: 'line',
    data: humidity_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Humedad',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} %`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' %';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Humedad',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const humidityChart = new Chart(
    document.getElementById('chartHumidity'),
    humidity_config
  );

  const pressure_data = {
    datasets: [{
      label: 'Presión Atmosférica',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($data_array,"P");
        ?>
      ],
    }]
  };

  const pressure_config = {
    type: 'line',
    data: pressure_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Presión Atmosférica',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} mb`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' mb';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Presión Atmosférica',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const pressureChart = new Chart(
    document.getElementById('chartPressure'),
    pressure_config
  );

  const voltage_data = {
    datasets: [
    {
      label: 'Voltaje del panel inclinado',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_1_array,"V");
        ?>
      ],
    },
    {
      label: 'Voltaje del panel estático',
      backgroundColor: 'rgb(208, 106, 34)',
      borderColor: 'rgb(208, 106, 34)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_2_array,"V");
        ?>
      ],
    }]
  };

  const voltage_config = {
    type: 'line',
    data: voltage_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Voltaje',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} V`,
                },
            },
            legend:
            {
                <?php
                    if(count($power_case_2_array)<=0)
                        echo 'display: false';
                ?>
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' V';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Voltaje',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const voltageChart = new Chart(
    document.getElementById('chartVoltage'),
    voltage_config
  );

  const current_data = {
    datasets: [
    {
      label: 'Corriente del panel inclinado',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_1_array,"C");
        ?>
      ],
    },
    {
      label: 'Corriente del panel estático',
      backgroundColor: 'rgb(208, 106, 34)',
      borderColor: 'rgb(208, 106, 34)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_2_array,"C");
        ?>
      ],
    }]
  };

  const current_config = {
    type: 'line',
    data: current_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Corriente',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} A`,
                },
            },
            legend:
            {
                <?php
                    if(count($power_case_2_array)<=0)
                        echo 'display: false';
                ?>
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' A';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Corriente',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const currentChart = new Chart(
    document.getElementById('chartCurrent'),
    current_config
  );

  const power_data = {
    datasets: [
    {
      label: 'Potencia del panel inclinado',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_1_array,"Q");
        ?>
      ],
    },
    {
      label: 'Potencia del panel estático',
      backgroundColor: 'rgb(208, 106, 34)',
      borderColor: 'rgb(208, 106, 34)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($power_case_2_array,"Q");
        ?>
      ],
    }]
  };

  const power_config = {
    type: 'line',
    data: power_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Potencia',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue} W`,
                },
            },
            legend:
            {
                <?php
                    if(count($power_case_2_array)<=0)
                        echo 'display: false';
                ?>
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + ' W';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Potencia',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const powerChart = new Chart(
    document.getElementById('chartPower'),
    power_config
  );

  const motor_data = {
    datasets: [
    {
      label: 'Ángulo de inclinación',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($data_array,"M");
        ?>
      ],
    }]
  };

  const motor_config = {
    type: 'line',
    data: motor_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Ángulo de inclinación del panel',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue}°`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + '°';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Ángulo de inclinación',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const motorChart = new Chart(
    document.getElementById('chartMotor'),
    motor_config
  );

  const azimuth_data = {
    datasets: [
    {
      label: 'Ángulo azimut',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($angles,"A");
        ?>
      ],
    }]
  };

  const azimuth_config = {
    type: 'line',
    data: azimuth_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Ángulo azimut',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue}°`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + '°';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Ángulo azimut',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const azimuthChart = new Chart(
    document.getElementById('chartAzimuth'),
    azimuth_config
  );

  const elevation_data = {
    datasets: [
    {
      label: 'Ángulo de elevación',
      backgroundColor: 'rgb(35, 137, 208)',
      borderColor: 'rgb(35, 137, 208)',
      pointBorderWidth: 2,
      tension: 0.2,
      data: [
        <?php
            $this->showChartDay($angles,"E");
        ?>
      ],
    }]
  };

  const elevation_config = {
    type: 'line',
    data: elevation_data,
    options: {
        plugins: {
            title: {
                display: true,
                text: 'Ángulo de elevación',
                font: {
                        size: 25
                    }
            },
            tooltip: {
                callbacks: {
                    label: (item) =>
                        `${item.dataset.label}: ${item.formattedValue}°`,
                },
            },
            legend:
            {
                display: false
            }
        },
        scales: {
            x: {
                title:
                {
                    display: true,
                    text: 'Hora del día',
                    font: {
                        size: 18
                    }
                }
            },
            y: {
                ticks: {
                    callback: function(value, index, ticks) {
                        return value + '°';
                    }
                },
                title:
                {
                    display: true,
                    text: 'Ángulo de elevación',
                    font: {
                        size: 18
                    }
                }
            }
        }
    }
  };

  const elevationChart = new Chart(
    document.getElementById('chartElevation'),
    elevation_config
  );
</script>

<script type="text/javascript" src="<?php echo URL?>public/js/datepicker.js"></script>