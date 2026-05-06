<script>
    // Wait for DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Get the data from PHP
    const monthlyData = @json($monthlyData);
    const weeklyData = @json($weeklyData);
    const dailyData = @json($dailyData);
    const allLabels = @json($allLabels);
    const totalweeklyErollcourses = @json($totalweeklyErollcourses);
    const dailyErollcourses = @json($dailyErollcourses);
    const totalmonthlyErollcourses = @json($totalmonthlyErollcourses);



    // Process monthly data
    const processedMonthlyData = new Array(12).fill(0);
    const monthNames = [
        'January', 'February', 'March', 'April', 'May', 'June',
        'July', 'August', 'September', 'October', 'November', 'December'
    ];

    // Create labels array with all months
    const currentYear = new Date().getFullYear();
    const monthLabels = monthNames.map((month, index) => {
        return `${month}`;
    });

    // Process the data into the correct format
    Object.entries(monthlyData).forEach(([key, value]) => {
        const [month] = key.split('-');
        processedMonthlyData[parseInt(month) - 1] = value;
    });

    // Area Chart
    const areaCtx = document.getElementById("chartArea");
    if (areaCtx) {
        new Chart(areaCtx, {
            type: 'line',
            data: {
                labels: ['Daily', 'Weekly', 'Monthly'],
                datasets: [
                    {
                        label: "Daily Income",
                        data: allLabels.map(label => dailyData[label] || 0),
                        borderColor: "#6c5ffc",
                        backgroundColor: "rgba(108, 95, 252, .1)",
                        fill: true
                    },
                    {
                        label: "Weekly Income",
                        data: allLabels.map(label => weeklyData[label] || 0),
                        borderColor: "rgba(5, 195, 251 ,0.9)",
                        backgroundColor: "rgba(5, 195, 251, 0.7)",
                        fill: true
                    },
                    {
                        label: "Monthly Income",
                        data: allLabels.map(label => monthlyData[label] || 0),
                        borderColor: "#05c3fb",
                        backgroundColor: "rgba(5, 195, 251, 0.5)",
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('en-US', {
                                    style: 'currency',
                                    currency: 'USD',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0
                                }).format(context.raw);
                            }
                        }
                    },
                    legend: {
                        labels: {
                            color: "#9ba6b5"
                        },
                    }
                },
                hover: {
                    mode: 'nearest',
                    intersect: true
                },
                scales: {
                    x: {
                        ticks: {
                            color: "#9ba6b5",
                            autoSkip: false,
                            maxRotation: 45,
                            minRotation: 45
                        },
                        grid: {
                            color: 'rgba(119, 119, 142, 0.2)'
                        }
                    },
                    y: {
                        ticks: {
                            beginAtZero: true,
                            color: "#9ba6b5",
                            callback: function(value) {
                                return new Intl.NumberFormat('en-US', {
                                    style: 'currency',
                                    currency: 'USD',
                                    minimumFractionDigits: 0,
                                    maximumFractionDigits: 0
                                }).format(value);
                            }
                        },
                        grid: {
                            color: 'rgba(119, 119, 142, 0.2)'
                        },
                    }
                }
            }
        });
    }
});
</script>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Get the data from PHP
    const totalweeklyErollcourses = @json($totalweeklyErollcourses);
    const dailyErollcourses = @json($dailyErollcourses);
    const totalmonthlyErollcourses = @json($totalmonthlyErollcourses);

    // Process daily enrollments
    const dailyEnrollments = dailyErollcourses.reduce((acc, item) => {
        acc[item.date] = item.count;
        return acc;
    }, {});

    // Helper function to get week range
    function getWeekDates(year, week) {
        const firstDayOfYear = new Date(year, 0, 1);
        const daysToFirstMonday = (8 - firstDayOfYear.getDay()) % 7;
        const firstMonday = new Date(year, 0, 1 + daysToFirstMonday);
        
        const startDate = new Date(firstMonday);
        startDate.setDate(firstMonday.getDate() + (week - 1) * 7);
        
        const endDate = new Date(startDate);
        endDate.setDate(startDate.getDate() + 6);
        
        const formatDate = (date) => {
            const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
            return `${months[date.getMonth()]} ${date.getDate()}`;
        };
        
        return `${formatDate(startDate)} - ${formatDate(endDate)}`;
    }

    // Process weekly enrollments
    const weeklyEnrollments = totalweeklyErollcourses.reduce((acc, item) => {
        const weekLabel = getWeekDates(item.year, item.week);
        acc[weekLabel] = item.count;
        return acc;
    }, {});

    // Process monthly enrollments
    const monthNames = ['January', 'February', 'March', 'April', 'May', 'June', 
                       'July', 'August', 'September', 'October', 'November', 'December'];
    
    const monthlyEnrollments = totalmonthlyErollcourses.reduce((acc, item) => {
        const monthLabel = `${monthNames[item.month - 1]} ${item.year}`;
        acc[monthLabel] = item.count;
        return acc;
    }, {});

    // Create date labels for x-axis (last 30 days)
    const labels = [];
    const endDate = new Date();
    const startDate = new Date();
    startDate.setDate(endDate.getDate() - 30);

    for (let d = new Date(startDate); d <= endDate; d.setDate(d.getDate() + 1)) {
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 
                       'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const dateStr = `${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()}`;
        labels.push(dateStr);
    }

    // Bar Chart
    const barCtx = document.getElementById("chartBar2");
    if (barCtx) {
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: "Daily Enrollments",
                        data: labels.map(label => dailyEnrollments[label] || 0),
                        backgroundColor: "rgba(108, 95, 252, 0.8)",
                        borderColor: "#6c5ffc",
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.5
                    },
                    {
                        label: "Weekly Enrollments",
                        data: labels.map(label => {
                            const currentDate = new Date(label);
                            const week = getWeekDates(currentDate.getFullYear(), 
                                Math.ceil((currentDate.getDate() + 1 + new Date(currentDate.getFullYear(), 
                                currentDate.getMonth(), 0).getDay()) / 7));
                            return weeklyEnrollments[week] || 0;
                        }),
                        backgroundColor: "rgba(5, 195, 251, 0.8)",
                        borderColor: "#05c3fb",
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.5
                    },
                    {
                        label: "Monthly Enrollments",
                        data: labels.map(label => {
                            const date = new Date(label);
                            const monthLabel = `${monthNames[date.getMonth()]} ${date.getFullYear()}`;
                            return monthlyEnrollments[monthLabel] || 0;
                        }),
                        backgroundColor: "rgba(247, 183, 49, 0.8)",
                        borderColor: "#f7b731",
                        borderWidth: 1,
                        borderRadius: 4,
                        barPercentage: 0.5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: {
                        ticks: {
                            color: "#9ba6b5",
                            maxRotation: 45,
                            minRotation: 45,
                            autoSkip: true,
                            maxTicksLimit: 15
                        },
                        grid: {
                            color: 'rgba(119, 119, 142, 0.2)'
                        },
                        stacked: false
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: "#9ba6b5",
                            callback: function(value) {
                                return Math.round(value);
                            }
                        },
                        grid: {
                            color: 'rgba(119, 119, 142, 0.2)'
                        },
                        stacked: false
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: "#9ba6b5"
                        },
                        position: 'top'
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                return `${context.dataset.label}: ${Math.round(context.raw)} enrollments`;
                            }
                        }
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false
                }
            }
        });
    }
});
</script>


<script>
 document.addEventListener('DOMContentLoaded', function() {
    // Get the data from PHP
    const data = @json($totalEarnMonthly);
  
    // Process data to get totals by month in correct order
    const monthTotals = Array(12).fill(0); // Array with 12 zeros (for each month)
    
    data.forEach(item => {
        // `item.month` is 1 (Jan) to 12 (Dec) - adjusting index by -1 for zero-based index
        monthTotals[item.month - 1] = item.total;
    });

    // Define labels for the full year
    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
  
    /* Bar-Chart1 */
    var ctx = document.getElementById("chartBar1").getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Sales',
                data: monthTotals,
                borderWidth: 2,
                backgroundColor: '#6c5ffc',
                borderColor: '#6c5ffc',
                pointBackgroundColor: '#ffffff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            legend: {
                display: true,
                labels: {
                    fontColor: "#9ba6b5"
                }
            },
            scales: {
                y: {
                    ticks: {
                        beginAtZero: true,
                        stepSize: 150,
                        color: "#9ba6b5",
                    },
                    grid: {
                        color: 'rgba(119, 119, 142, 0.2)'
                    }
                },
                x: {
                    ticks: {
                        color: "#9ba6b5",
                    },
                    grid: {
                        display: false,
                        color: 'rgba(119, 119, 142, 0.2)'
                    }
                }
            }
        }
    });
});
  </script>

<script>
    // Get data from PHP
    const weeklyEnrollCourse = @json($weeklyEnrollCourse); // Weekly enrollment data
    const monthlyEnrollCourse = @json($monthlyEnrollCourse); // Monthly enrollment data

    // Prepare weekly data
    const weeklyData = Array(7).fill(0);
    weeklyEnrollCourse.forEach(item => {
        const weekIndex = item.week - 1; // Adjusting week index to match array (0-6)
        if (weekIndex >= 0 && weekIndex < 7) {
            weeklyData[weekIndex] = item.count; // Populate weekly data
        }
    });

    // Prepare monthly data (first 7 months)
    const monthlyData = Array(12).fill(0);
    monthlyEnrollCourse.forEach(item => {
        const monthIndex = item.month - 1; // Adjusting month index to match array (0-11)
        if (monthIndex >= 0 && monthIndex < 12) {
            monthlyData[monthIndex] = item.count; // Populate monthly data
        }
    });

    /* Bar-Chart2 */
    var ctx = document.getElementById("chartBar3").getContext('2d');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul"], // Labels for the bar chart
            datasets: [{
                label: "Weekly Enrollments",
                data: weeklyData.slice(0, 7), // Use the first 7 days of the week
                borderColor: "#6c5ffc",
                borderWidth: "0",
                backgroundColor: "#6c5ffc"
            }, {
                label: "Monthly Enrollments",
                data: monthlyData.slice(0, 7), // Use the first 7 months for comparison
                borderColor: "#05c3fb",
                borderWidth: "0",
                backgroundColor: "#05c3fb"
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    barPercentage: 0.4,
                    barValueSpacing: 0,
                    barDatasetSpacing: 0,
                    barRadius: 0,
                    ticks: {
                        color: "#9ba6b5",
                    },
                    grid: {
                        color: 'rgba(119, 119, 142, 0.2)'
                    }
                },
                y: {
                    ticks: {
                        beginAtZero: true,
                        color: "#9ba6b5",
                    },
                    grid: {
                        color: 'rgba(119, 119, 142, 0.2)'
                    },
                }
            },
            legend: {
                labels: {
                    color: "#9ba6b5"
                },
            },
        }
    });
</script>
