var salesOptions = {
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
    colors: ['#345cfd', '#1ccab8', '#f614cd'],
    series: [
        {
            name: 'Credit/Debit',
            data: monthlySales
        }, {
            name: 'Epic Points',
            data: monthlyEpicSales
        }, {
            name: 'Masaya Points',
            data: monthlyMasayaSales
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
            text: 'Revenue',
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
                return "₱" + val.toLocaleString() + ""
            }
        }
    }
}

var salesChart = new ApexCharts(
    document.querySelector("#sales_overview"),
    salesOptions
);

salesChart.render();


//   Hotel Overview
var hotelOptions = {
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

    series: [active, inactive],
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
    labels: ["Active", "Inactive"],
    colors: ["#FCDC94", "#C8CFA0"],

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
                return val + " %"
            }
        }
    }

}

var hotelChart = new ApexCharts(
    document.querySelector("#hotel_overview"),
    hotelOptions
);

hotelChart.render();

// Hotel Expiration Overview
var hotelExpirationOptions = {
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

    series: [expiring, expired],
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
    labels: ["Expiring This Month", "Expired"],
    colors: ["#78ABA8", "#EF9C66"],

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
                return val + " %"
            }
        }
    }

}

var hotelExpirationChart = new ApexCharts(
    document.querySelector("#hotel_expiring_overview"),
    hotelExpirationOptions
);

hotelExpirationChart.render();

//   Hotel Sales
var hotelSalesOptions = {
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
    colors: ["#1ccab8"],
    series: [
        {
            name: 'Sold Rooms',
            data: hotelSales
        },],
    xaxis: {
        categories: hotels,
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
            text: 'Sold Room',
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
                return "" + val.toLocaleString() + ""
            }
        }
    }
}
var dailyRevenueOptions = {
    chart: {
        height: 340,
        type: 'line',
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
        colors: ['#345cfd', '#1ccab8', '#f614cd']
    },
    colors: ["#345cfd", "#1ccab8", '#f614cd'],
    series: [
        {
            name: 'Cash / Debit',
            data: dailySales
        }, {
            name: 'Epic Points',
            data: dailyEpicSales
        }, {
            name: 'Masaya Points',
            data: dailyMasayaSales
        }],
    xaxis: {
        categories: days,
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
            text: 'Revenue',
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
                return val.toLocaleString() + ""
            }
        }
    }
}
var revenueChart = new ApexCharts(
    document.querySelector("#daily_revenue"),
    dailyRevenueOptions
);
revenueChart.render();

// Daily Bookings
var dailyBookingsOptions = {
    chart: {
        height: 340,
        type: 'line',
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
        colors: ['#345cfd']
    },
    colors: ["#345cfd"],
    series: [
        {
            name: 'Successful Bookings',
            data: dailyBookingsReport
        }],
    xaxis: {
        categories: days,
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
            text: 'Bookings x Rooms',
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
                return val.toLocaleString() + ""
            }
        }
    }
}
var bookingsChart = new ApexCharts(
    document.querySelector("#daily_bookings"),
    dailyBookingsOptions
);
bookingsChart.render();

// Daily Room Count
var dailyCountOptions = {
    chart: {
        height: 340,
        type: 'line',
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
        colors: ['#345cfd']
    },
    colors: ["#345cfd"],
    series: [
        {
            name: 'No. of Rooms Booked for this day',
            data: dailyRoomCountReport
        }],
    xaxis: {
        categories: days,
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
            text: 'No. of Rooms Booked for this day',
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
                return val.toLocaleString() + ""
            }
        }
    }
}
var countChart = new ApexCharts(
    document.querySelector("#daily_count"),
    dailyCountOptions
);
countChart.render();

// Daily Bookings Room Count
var dailyBookingsRoomCountOptions = {
    chart: {
        height: 340,
        type: 'line',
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
        colors: ['#345cfd']
    },
    colors: ["#345cfd"],
    series: [
        {
            name: 'No. of Rooms Booked on this day',
            data: dailyRoomCountBookings
        }],
    xaxis: {
        categories: days,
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
            text: 'No. of Rooms Booked on this day',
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
                return val.toLocaleString() + ""
            }
        }
    }
}
var bookingsRoomCountChart = new ApexCharts(
    document.querySelector("#daily_bookingRoomCount"),
    dailyBookingsRoomCountOptions
);
bookingsRoomCountChart.render();
