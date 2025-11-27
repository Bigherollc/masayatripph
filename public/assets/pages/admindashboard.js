/**
 * Theme: Metrica - Responsive Bootstrap 4 Admin Dashboard
 * Author: Mannatthemes
 * Dashboard Js
 */


  //colunm-1
  
  var hotelOptions = {
    chart: {
        height: 340,
        type: 'bar',
        toolbar: {
            show: false
        }
    },
    plotOptions: {
        bar: {
            horizontal: false,
            endingShape: 'rounded',
            columnWidth: '25%',
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    colors: ["#1ccab8", '#2a76f4'],
    series: [{
        name: 'New Hotel',
        data: hotelMonthlyNewCount
    }, {
        name: 'Total Hotels',
        data: hotelMonthlyTotalCount
    },],
    xaxis: {
        categories: months,
        axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
        },    
    },
    legend: {
      offsetY: 6,
    },
    yaxis: {
        title: {
            text: 'Hotels',
        },
    },
    fill: {
        opacity: 1
  
    },
    // legend: {
    //     floating: true
    // },
    grid: {
        row: {
            colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.2,           
        },
        strokeDashArray: 4,
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "" + val + " Hotels"
            }
        }
    }
  }
  
  var hotelChart = new ApexCharts(
    document.querySelector("#hotel_overview"),
    hotelOptions
  );

  hotelChart.render();
  
  var customerOptions = {
    chart: {
        height: 340,
        type: 'bar',
        toolbar: {
            show: false
        }
    },
    plotOptions: {
        bar: {
            horizontal: false,
            endingShape: 'rounded',
            columnWidth: '25%',
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    colors: ["#1ccab8", '#2a76f4'],
    series: [{
        name: 'New Customer',
        data: customerMonthlyNewCount
    }, {
        name: 'Total Customers',
        data: customerMonthlyTotalCount
    },],
    xaxis: {
        categories: months,
        axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
        },    
    },
    legend: {
      offsetY: 6,
    },
    yaxis: {
        title: {
            text: 'Customers',
        },
    },
    fill: {
        opacity: 1
  
    },
    // legend: {
    //     floating: true
    // },
    grid: {
        row: {
            colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.2,           
        },
        strokeDashArray: 4,
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "" + val + " Customers"
            }
        }
    }
  }

  var customerChart = new ApexCharts(
    document.querySelector("#customer_overview"),
    customerOptions
  );
   
  customerChart.render();

//   Travel Package 
var packageOptions = {
    chart: {
        height: 340,
        type: 'bar',
        toolbar: {
            show: false
        }
    },
    plotOptions: {
        bar: {
            horizontal: false,
            endingShape: 'rounded',
            columnWidth: '25%',
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    colors: ["#1ccab8", '#2a76f4'],
    series: [{
        name: 'New Travel Package',
        data: travelPackageMonthlyNewCount
    }, {
        name: 'Total Travel Packages',
        data: travelPackageMonthlyTotalCount
    },],
    xaxis: {
        categories: months,
        axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
        },    
    },
    legend: {
      offsetY: 6,
    },
    yaxis: {
        title: {
            text: 'Travel Packages',
        },
    },
    fill: {
        opacity: 1
  
    },
    // legend: {
    //     floating: true
    // },
    grid: {
        row: {
            colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.2,           
        },
        strokeDashArray: 4,
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "" + val + " Travel Packages"
            }
        }
    }
  }

  var travelPackageChart = new ApexCharts(
    document.querySelector("#travel_package_overview"),
    packageOptions
  );
   
  travelPackageChart.render();


//   Room
var roomOptions = {
    chart: {
        height: 340,
        type: 'bar',
        toolbar: {
            show: false
        }
    },
    plotOptions: {
        bar: {
            horizontal: false,
            endingShape: 'rounded',
            columnWidth: '25%',
        },
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: true,
        width: 2,
        colors: ['transparent']
    },
    colors: ["#1ccab8", '#2a76f4'],
    series: [{
        name: 'New Room',
        data: roomMonthlyNewCount
    }, {
        name: 'Total Rooms',
        data: roomMonthlyTotalCount
    },],
    xaxis: {
        categories: months,
        axisBorder: {
          show: true,
          color: '#bec7e0',
        },  
        axisTicks: {
          show: true,
          color: '#bec7e0',
        },    
    },
    legend: {
      offsetY: 6,
    },
    yaxis: {
        title: {
            text: 'Rooms',
        },
    },
    fill: {
        opacity: 1
  
    },
    // legend: {
    //     floating: true
    // },
    grid: {
        row: {
            colors: ['transparent', 'transparent'], // takes an array which will be repeated on columns
            opacity: 0.2,           
        },
        strokeDashArray: 4,
    },
    tooltip: {
        y: {
            formatter: function (val) {
                return "" + val + " Rooms"
            }
        }
    }
  }

  var roomChart = new ApexCharts(
    document.querySelector("#room_overview"),
    roomOptions
  );
   
  roomChart.render();
  
  
//   Device-widget
//   var options = {
//     chart: {
//         height: 270,
//         type: 'donut',
//     }, 
//     plotOptions: {
//       pie: {
//         donut: {
//           size: '85%'
//         }
//       }
//     },
//     dataLabels: {
//       enabled: false,
//     },

//     stroke: {
//       show: true,
//       width: 2,
//       colors: ['transparent']
//     },
   
//     series: [activeVoucherPercent, inactiveVoucherPercent],
//     legend: {
//         show: true,
//         position: 'bottom',
//         horizontalAlign: 'center',
//         verticalAlign: 'middle',
//         floating: false,
//         fontSize: '14px',
//         offsetX: 0,
//         offsetY: 5
//     },
//     labels: [ "Active", "Inactive"],
//     colors: ["#41cbd8", "#ff9f43"],
   
//     responsive: [{
//         breakpoint: 600,
//         options: {
//           plotOptions: {
//               donut: {
//                 customScale: 0.2
//               }
//             },        
//             chart: {
//                 height: 240
//             },
//             legend: {
//                 show: false
//             },
//         }
//     }],
  
//     tooltip: {
//       y: {
//           formatter: function (val) {
//               return   val + " %"
//           }
//       }
//     }
    
//   }
  
//   var chart = new ApexCharts(
//     document.querySelector("#voucher_overview"),
//     options
//   );
  
//   chart.render();

//   Transaction Overview
var transactionOptions = {
    chart: {
        height: 270,
        type: 'donut',
    }, 
    plotOptions: {
      pie: {
        donut: {
          size: '85%'
        }
      }
    },
    dataLabels: {
      enabled: false,
    },

    stroke: {
      show: true,
      width: 5,
      colors: ['transparent']
    },
   
    series: [cartTransactions, likedTransactions, paidTransactions, unpaidTransactions, cancelledTransactions],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 5
    },
    labels: [ "Cart", "Liked", "Paid", "Unpaid", "Cancelled"],
    colors: ["#FCDC94", "#C8CFA0", "#78ABA8", "#EF9C66", "#E88D67"],
   
    responsive: [{
        breakpoint: 600,
        options: {
          plotOptions: {
              donut: {
                customScale: 0.2
              }
            },        
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }],
  
    tooltip: {
      y: {
          formatter: function (val) {
              return   val + " %"
          }
      }
    }
    
  }
  
  var transactionChart = new ApexCharts(
    document.querySelector("#transaction_overview"),
    transactionOptions
  );
  
  transactionChart.render();

//   Travel Package Graph
var packageGraph = {
    chart: {
        height: 270,
        type: 'donut',
    }, 
    plotOptions: {
      pie: {
        donut: {
          size: '85%'
        }
      }
    },
    dataLabels: {
      enabled: false,
    },

    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
   
    series: [activeTravelPackagePercentage, inactiveTravelPackagePercentage],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 5
    },
    labels: [ "Active", "Inactive"],
    colors: ["#41cbd8", "#ff9f43"],
   
    responsive: [{
        breakpoint: 600,
        options: {
          plotOptions: {
              donut: {
                customScale: 0.2
              }
            },        
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }],
  
    tooltip: {
      y: {
          formatter: function (val) {
              return   val + " %"
          }
      }
    }
    
  }
  
  var travelPackageGraph = new ApexCharts(
    document.querySelector("#travel_package_graph"),
    packageGraph
  );
  
  travelPackageGraph.render();

  
//   Room Graph
var roomGraphOptions = {
    chart: {
        height: 270,
        type: 'donut',
    }, 
    plotOptions: {
      pie: {
        donut: {
          size: '85%'
        }
      }
    },
    dataLabels: {
      enabled: false,
    },

    stroke: {
      show: true,
      width: 2,
      colors: ['transparent']
    },
   
    series: [activeRoomsPercentage, inactiveRoomsPercentage],
    legend: {
        show: true,
        position: 'bottom',
        horizontalAlign: 'center',
        verticalAlign: 'middle',
        floating: false,
        fontSize: '14px',
        offsetX: 0,
        offsetY: 5
    },
    labels: [ "Active", "Inactive"],
    colors: ["#41cbd8", "#ff9f43"],
   
    responsive: [{
        breakpoint: 600,
        options: {
          plotOptions: {
              donut: {
                customScale: 0.2
              }
            },        
            chart: {
                height: 240
            },
            legend: {
                show: false
            },
        }
    }],
  
    tooltip: {
      y: {
          formatter: function (val) {
              return   val + " %"
          }
      }
    }
    
  }
  
  var roomGraph = new ApexCharts(
    document.querySelector("#room_graph"),
    roomGraphOptions
  );
  
  roomGraph.render();

